<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Sala;
use App\Models\Laboratorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AgendamentoController extends Controller
{
    public function index()
    {
        // Auto-concluir reservas passadas que estavam aprovadas
        Agendamento::where('status_agendamento', 'aprovado')
            ->where('data_hora_fim', '<', now())
            ->update(['status_agendamento' => 'concluida']);

        $query = Agendamento::with(['user', 'sala', 'laboratorio'])->orderBy('data_hora_inicio', 'desc');

        if (!Auth::user()->isAprovador()) {
            $query->where('user_id', Auth::id());
        }

        $agendamentos = $query->get();
        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create()
    {
        $salas = Sala::where('status_sala', 'disponivel')->get();
        $laboratorios = Laboratorio::where('status_laboratorio', 'disponivel')->get();
        return view('agendamentos.create', compact('salas', 'laboratorios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sala_id' => [
                'nullable',
                Rule::exists('salas', 'id')->where('status_sala', 'disponivel'),
            ],
            'laboratorio_id' => [
                'nullable',
                Rule::exists('laboratorios', 'id')->where('status_laboratorio', 'disponivel'),
            ],
            'data_hora_inicio' => 'required|date',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
        ]);

        if (empty($validated['sala_id']) && empty($validated['laboratorio_id'])) {
            return back()->withErrors(['error' => 'Selecione uma sala ou um laboratório.'])->withInput();
        }

        if (!empty($validated['sala_id']) && !empty($validated['laboratorio_id'])) {
            return back()->withErrors(['error' => 'Você não pode agendar uma sala e um laboratório ao mesmo tempo. Selecione apenas um.'])->withInput();
        }

        $validated['user_id'] = Auth::id();

        // Checar conflitos de horário com agendamentos já aprovados
        $overlapQuery = Agendamento::where('status_agendamento', 'aprovado')
            ->where(function ($query) use ($validated) {
                $query->where('data_hora_inicio', '<', $validated['data_hora_fim'])
                      ->where('data_hora_fim', '>', $validated['data_hora_inicio']);
            });

        if (!empty($validated['sala_id'])) {
            $overlapQuery->where('sala_id', $validated['sala_id']);
        } else {
            $overlapQuery->where('laboratorio_id', $validated['laboratorio_id']);
        }

        $hasOverlap = $overlapQuery->exists();

        // Aplica as regras de negócio
        if ($hasOverlap) {
            $validated['status_agendamento'] = 'rejeitado';
            $message = 'Agendamento registrado como REJEITADO automaticamente devido a choque de horário com uma reserva aprovada.';
        } else {
            $validated['status_agendamento'] = 'pendente';
            $message = 'Agendamento solicitado e está PENDENTE de aprovação.';
        }

        Agendamento::create($validated);

        return redirect()->route('agendamentos.index')->with('success', $message);
    }

    public function show(Agendamento $agendamento)
    {
        if (!Auth::user()->isAprovador() && $agendamento->user_id !== Auth::id()) {
            abort(403, 'Acesso negado a este agendamento.');
        }

        $agendamento->load(['user', 'sala', 'laboratorio']);
        return view('agendamentos.show', compact('agendamento'));
    }

    public function edit(Agendamento $agendamento)
    {
        $isAprovador = Auth::user()->isAprovador();

        if (!$isAprovador && ($agendamento->user_id !== Auth::id() || $agendamento->status_agendamento !== 'pendente')) {
            abort(403, 'Você não tem permissão para editar este agendamento.');
        }

        $salas = Sala::where('status_sala', 'disponivel')->get();
        $laboratorios = Laboratorio::where('status_laboratorio', 'disponivel')->get();
        return view('agendamentos.edit', compact('agendamento', 'salas', 'laboratorios'));
    }

    public function update(Request $request, Agendamento $agendamento)
    {
        $isAprovador = Auth::user()->isAprovador();

        if (!$isAprovador && ($agendamento->user_id !== Auth::id() || $agendamento->status_agendamento !== 'pendente')) {
            abort(403, 'Você não tem permissão para atualizar este agendamento.');
        }

        if (!$isAprovador && in_array($request->input('status_agendamento'), ['aprovado', 'rejeitado'], true)) {
            abort(403, 'Apenas aprovadores podem aprovar ou rejeitar agendamentos.');
        }

        $allowedStatuses = $isAprovador
            ? 'pendente,aprovado,rejeitado,cancelado,concluida'
            : 'pendente,cancelado';

        $validated = $request->validate([
            'sala_id' => [
                'nullable',
                Rule::exists('salas', 'id')->where('status_sala', 'disponivel'),
            ],
            'laboratorio_id' => [
                'nullable',
                Rule::exists('laboratorios', 'id')->where('status_laboratorio', 'disponivel'),
            ],
            'data_hora_inicio' => 'required|date',
            'data_hora_fim' => 'required|date|after:data_hora_inicio',
            'status_agendamento' => 'required|string|in:' . $allowedStatuses,
        ]);

        if (empty($validated['sala_id']) && empty($validated['laboratorio_id'])) {
            return back()->withErrors(['error' => 'Selecione uma sala ou um laboratório.'])->withInput();
        }

        if (!empty($validated['sala_id']) && !empty($validated['laboratorio_id'])) {
            return back()->withErrors(['error' => 'Você não pode agendar uma sala e um laboratório ao mesmo tempo. Selecione apenas um.'])->withInput();
        }

        // Se estiver tentando aprovar, verificar conflito com outro aprovado (ignorando este mesmo id)
        if ($validated['status_agendamento'] === 'aprovado') {
            $overlapQuery = Agendamento::where('status_agendamento', 'aprovado')
                ->where('id', '!=', $agendamento->id)
                ->where(function ($query) use ($validated) {
                    $query->where('data_hora_inicio', '<', $validated['data_hora_fim'])
                          ->where('data_hora_fim', '>', $validated['data_hora_inicio']);
                });

            if (!empty($validated['sala_id'])) {
                $overlapQuery->where('sala_id', $validated['sala_id']);
            } else {
                $overlapQuery->where('laboratorio_id', $validated['laboratorio_id']);
            }

            if ($overlapQuery->exists()) {
                return back()->withErrors(['error' => 'Não é possível aprovar este agendamento pois há choque de horário com outra reserva já aprovada.'])->withInput();
            }
        }

        $agendamento->update($validated);

        return redirect()->route('agendamentos.index')->with('success', 'Agendamento atualizado com sucesso.');
    }

    public function aprovar(Agendamento $agendamento)
    {
        if (!Auth::user()->isAprovador()) {
            abort(403, 'Apenas aprovadores podem aprovar agendamentos.');
        }

        $overlapQuery = Agendamento::where('status_agendamento', 'aprovado')
            ->where('id', '!=', $agendamento->id)
            ->where(function ($query) use ($agendamento) {
                $query->where('data_hora_inicio', '<', $agendamento->data_hora_fim)
                    ->where('data_hora_fim', '>', $agendamento->data_hora_inicio);
            });

        if (!empty($agendamento->sala_id)) {
            $overlapQuery->where('sala_id', $agendamento->sala_id);
        } else {
            $overlapQuery->where('laboratorio_id', $agendamento->laboratorio_id);
        }

        if ($overlapQuery->exists()) {
            return back()->withErrors(['error' => 'Não é possível aprovar este agendamento pois há choque de horário com outra reserva já aprovada.']);
        }

        $agendamento->update(['status_agendamento' => 'aprovado']);

        return redirect()->route('agendamentos.index')->with('success', 'Agendamento aprovado com sucesso.');
    }

    public function rejeitar(Agendamento $agendamento)
    {
        if (!Auth::user()->isAprovador()) {
            abort(403, 'Apenas aprovadores podem rejeitar agendamentos.');
        }

        $agendamento->update(['status_agendamento' => 'rejeitado']);

        return redirect()->route('agendamentos.index')->with('success', 'Agendamento rejeitado com sucesso.');
    }

    public function destroy(Agendamento $agendamento)
    {
        $isAprovador = Auth::user()->isAprovador();

        if (!$isAprovador && $agendamento->user_id !== Auth::id()) {
            abort(403, 'Você não tem permissão para cancelar este agendamento.');
        }

        if (in_array($agendamento->status_agendamento, ['cancelado', 'concluida'], true)) {
            return back()->withErrors(['error' => 'Este agendamento não pode mais ser cancelado.']);
        }

        $agendamento->update(['status_agendamento' => 'cancelado']);

        return redirect()->route('agendamentos.index')->with('success', 'Agendamento cancelado com sucesso.');
    }
}
