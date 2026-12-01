<?php

namespace App\Http\Controllers;

use App\Models\Laboratorio;
use App\Models\Manutencao;
use App\Models\Maquina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManutencaoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Manutencao::with(['maquina.laboratorio', 'user'])->latest();

        if ($request->filled('laboratorio_id')) {
            $query->whereHas('maquina', function ($q) use ($request) {
                $q->where('laboratorio_id', $request->input('laboratorio_id'));
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), Manutencao::STATUSES, true)) {
            $query->where('status', $request->input('status'));
        }

        $manutencoes = $query->get();
        $laboratorios = Laboratorio::orderBy('nome')->get();
        $statuses = Manutencao::STATUSES;

        return view('manutencoes.index', compact('manutencoes', 'laboratorios', 'statuses'));
    }

    public function minhas(): View
    {
        $manutencoes = Manutencao::with(['maquina.laboratorio'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('manutencoes.minhas', compact('manutencoes'));
    }

    public function store(Request $request, Maquina $maquina): RedirectResponse
    {
        $validated = $request->validate([
            'descricao_problema' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $jaExisteAtiva = Manutencao::where('maquina_id', $maquina->id)
            ->whereIn('status', Manutencao::ACTIVE_STATUSES)
            ->exists();

        if ($jaExisteAtiva) {
            return back()
                ->withErrors(['descricao_problema' => 'Esta máquina já possui um chamado de manutenção aberto ou em andamento.'])
                ->withInput();
        }

        Manutencao::create([
            'maquina_id' => $maquina->id,
            'user_id' => Auth::id(),
            'descricao_problema' => $validated['descricao_problema'],
            'status' => Manutencao::STATUS_ABERTA,
        ]);

        return redirect()
            ->route('manutencoes.minhas')
            ->with('success', "Chamado de manutenção aberto para a máquina {$maquina->identificacao}.");
    }

    public function update(Request $request, Manutencao $manutencao): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Manutencao::STATUSES)],
            'observacao_gestor' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($manutencao, $validated) {
            $status = $validated['status'];
            $resolvidoEm = in_array($status, [Manutencao::STATUS_CONCLUIDA, Manutencao::STATUS_CANCELADA], true)
                ? now()
                : null;

            $manutencao->update([
                'status' => $status,
                'observacao_gestor' => $validated['observacao_gestor'] ?? $manutencao->observacao_gestor,
                'resolvido_em' => $resolvidoEm,
            ]);

            if ($status === Manutencao::STATUS_EM_ANDAMENTO) {
                $manutencao->maquina->update(['status' => Maquina::STATUS_EM_MANUTENCAO]);
            } elseif (in_array($status, [Manutencao::STATUS_CONCLUIDA, Manutencao::STATUS_CANCELADA], true)) {
                $manutencao->maquina->update(['status' => Maquina::STATUS_DISPONIVEL]);
            }
        });

        return redirect()
            ->route('manutencoes.index')
            ->with('success', 'Chamado de manutenção atualizado com sucesso.');
    }
}
