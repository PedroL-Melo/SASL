<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Sala;
use App\Models\Laboratorio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
        $salas = Sala::where('status_sala', 'disponivel')->orderBy('nome')->get();
        $laboratorios = Laboratorio::with(['maquinas.manutencaoAtiva'])
            ->where('status_laboratorio', 'disponivel')
            ->orderBy('nome')
            ->get();
        $turnos = config('horarios.turnos', []);

        return view('agendamentos.create', compact('salas', 'laboratorios', 'turnos'));
    }

    public function disponibilidade(Request $request)
    {
        $validated = $request->validate([
            'tipo' => ['required', 'string', Rule::in(['sala', 'laboratorio'])],
            'espaco_id' => ['required', 'integer'],
            'data' => ['required', 'date_format:Y-m-d'],
        ]);

        $espaco = $validated['tipo'] === 'sala'
            ? Sala::where('id', $validated['espaco_id'])->where('status_sala', 'disponivel')->firstOrFail()
            : Laboratorio::where('id', $validated['espaco_id'])->where('status_laboratorio', 'disponivel')->firstOrFail();

        $dayStart = Carbon::createFromFormat('Y-m-d', $validated['data'])->startOfDay();
        $dayEnd = $dayStart->copy()->endOfDay();

        $reservasQuery = Agendamento::whereIn('status_agendamento', ['aprovado', 'pendente'])
            ->where('data_hora_inicio', '<', $dayEnd)
            ->where('data_hora_fim', '>', $dayStart);

        if ($validated['tipo'] === 'sala') {
            $reservasQuery->where('sala_id', $espaco->id);
        } else {
            $reservasQuery->where('laboratorio_id', $espaco->id);
        }

        $reservas = $reservasQuery->get();
        $turnosConfig = config('horarios.turnos', []);
        $turnos = [];

        foreach ($turnosConfig as $nomeTurno => $blocos) {
            $horarios = [];

            foreach ($blocos as $bloco) {
                $slotStart = Carbon::createFromFormat('Y-m-d H:i', $validated['data'] . ' ' . $bloco['inicio']);
                $slotEnd = Carbon::createFromFormat('Y-m-d H:i', $validated['data'] . ' ' . $bloco['fim']);

                $status = 'disponivel';
                foreach ($reservas as $reserva) {
                    $resStart = Carbon::parse($reserva->data_hora_inicio);
                    $resEnd = Carbon::parse($reserva->data_hora_fim);

                    if ($resStart->lt($slotEnd) && $resEnd->gt($slotStart)) {
                        if ($reserva->status_agendamento === 'aprovado') {
                            $status = 'aprovado';
                            break;
                        }
                        $status = 'pendente';
                    }
                }

                $horarios[] = [
                    'valor' => $bloco['inicio'] . '-' . $bloco['fim'],
                    'inicio' => $bloco['inicio'],
                    'fim' => $bloco['fim'],
                    'label' => $bloco['inicio'] . ' - ' . $bloco['fim'],
                    'status' => $status,
                ];
            }

            $turnos[] = [
                'nome' => $nomeTurno,
                'horarios' => $horarios,
            ];
        }

        return response()->json([
            'espaco' => [
                'id' => $espaco->id,
                'tipo' => $validated['tipo'],
                'nome' => $espaco->nome,
                'capacidade' => $espaco->capacidade,
                'bloco' => $espaco->bloco,
                'piso' => $espaco->piso,
            ],
            'data' => $validated['data'],
            'turnos' => $turnos,
        ]);
    }

    public function store(Request $request)
    {
        $usingSlots = $request->filled('data') || $request->has('horarios');

        $rules = [
            'sala_id' => [
                'nullable',
                Rule::exists('salas', 'id')->where('status_sala', 'disponivel'),
            ],
            'laboratorio_id' => [
                'nullable',
                Rule::exists('laboratorios', 'id')->where('status_laboratorio', 'disponivel'),
            ],
        ];

        if ($usingSlots) {
            $validSlots = collect(config('horarios.turnos', []))
                ->flatten(1)
                ->map(fn ($b) => $b['inicio'] . '-' . $b['fim'])
                ->all();

            $rules['data'] = ['required', 'date_format:Y-m-d'];
            $rules['horarios'] = ['required', 'array', 'min:1'];
            $rules['horarios.*'] = ['required', 'string', Rule::in($validSlots)];
        } else {
            $rules['data_hora_inicio'] = 'required|date';
            $rules['data_hora_fim'] = 'required|date|after:data_hora_inicio';
        }

        $validated = $request->validate($rules);

        if (empty($validated['sala_id']) && empty($validated['laboratorio_id'])) {
            return back()->withErrors(['error' => 'Selecione uma sala ou um laboratório.'])->withInput();
        }

        if (!empty($validated['sala_id']) && !empty($validated['laboratorio_id'])) {
            return back()->withErrors(['error' => 'Você não pode agendar uma sala e um laboratório ao mesmo tempo. Selecione apenas um.'])->withInput();
        }

        $intervalos = [];
        if ($usingSlots) {
            foreach (array_unique($validated['horarios']) as $slot) {
                [$inicio, $fim] = explode('-', $slot);
                $intervalos[] = [
                    'inicio' => Carbon::createFromFormat('Y-m-d H:i', $validated['data'] . ' ' . $inicio)->format('Y-m-d H:i:s'),
                    'fim' => Carbon::createFromFormat('Y-m-d H:i', $validated['data'] . ' ' . $fim)->format('Y-m-d H:i:s'),
                ];
            }
        } else {
            $intervalos[] = [
                'inicio' => Carbon::parse($validated['data_hora_inicio'])->format('Y-m-d H:i:s'),
                'fim' => Carbon::parse($validated['data_hora_fim'])->format('Y-m-d H:i:s'),
            ];
        }

        try {
            DB::transaction(function () use ($validated, $intervalos) {
                foreach ($intervalos as $intervalo) {
                    $overlapQuery = Agendamento::whereIn('status_agendamento', ['aprovado', 'pendente'])
                        ->where('data_hora_inicio', '<', $intervalo['fim'])
                        ->where('data_hora_fim', '>', $intervalo['inicio']);

                    if (!empty($validated['sala_id'])) {
                        $overlapQuery->where('sala_id', $validated['sala_id']);
                    } else {
                        $overlapQuery->where('laboratorio_id', $validated['laboratorio_id']);
                    }

                    if ($overlapQuery->lockForUpdate()->exists()) {
                        throw ValidationException::withMessages([
                            'horarios' => 'Um ou mais horários selecionados já estão ocupados ou pendentes de aprovação.',
                        ]);
                    }
                }

                foreach ($intervalos as $intervalo) {
                    Agendamento::create([
                        'user_id' => Auth::id(),
                        'sala_id' => $validated['sala_id'] ?? null,
                        'laboratorio_id' => $validated['laboratorio_id'] ?? null,
                        'data_hora_inicio' => $intervalo['inicio'],
                        'data_hora_fim' => $intervalo['fim'],
                        'status_agendamento' => 'pendente',
                    ]);
                }
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        $total = count($intervalos);
        $message = $total > 1
            ? "{$total} agendamentos solicitados e estão PENDENTES de aprovação."
            : 'Agendamento solicitado e está PENDENTE de aprovação.';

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
