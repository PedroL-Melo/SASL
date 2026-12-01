<?php

namespace App\Http\Controllers;

use App\Models\Laboratorio;
use App\Models\Maquina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaquinaController extends Controller
{
    public function index(Laboratorio $laboratorio): View
    {
        $maquinas = $laboratorio->maquinas()->get();
        $statuses = Maquina::STATUSES;

        return view('laboratorios.maquinas.index', compact('laboratorio', 'maquinas', 'statuses'));
    }

    public function store(Request $request, Laboratorio $laboratorio): RedirectResponse
    {
        $validated = $request->validate([
            'identificacao' => [
                'required',
                'string',
                'max:50',
                Rule::unique('maquinas', 'identificacao')->where('laboratorio_id', $laboratorio->id),
            ],
            'processador' => ['required', 'string', 'max:100'],
            'placa_video' => ['required', 'string', 'max:100'],
            'memoria_ram' => ['required', 'string', 'max:50'],
            'status' => ['required', 'string', Rule::in(Maquina::STATUSES)],
            'observacoes' => ['nullable', 'string', 'max:500'],
        ]);

        $laboratorio->maquinas()->create($validated);

        return redirect()
            ->route('laboratorios.maquinas.index', $laboratorio)
            ->with('success', "Máquina {$validated['identificacao']} cadastrada com sucesso.");
    }

    public function update(Request $request, Laboratorio $laboratorio, Maquina $maquina): RedirectResponse
    {
        abort_unless($maquina->laboratorio_id === $laboratorio->id, 404);

        $validated = $request->validate([
            'identificacao' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('maquinas', 'identificacao')
                    ->where('laboratorio_id', $laboratorio->id)
                    ->ignore($maquina->id),
            ],
            'processador' => ['sometimes', 'required', 'string', 'max:100'],
            'placa_video' => ['sometimes', 'required', 'string', 'max:100'],
            'memoria_ram' => ['sometimes', 'required', 'string', 'max:50'],
            'status' => ['required', 'string', Rule::in(Maquina::STATUSES)],
            'observacoes' => ['nullable', 'string', 'max:500'],
        ]);

        $maquina->update($validated);

        return redirect()
            ->route('laboratorios.maquinas.index', $laboratorio)
            ->with('success', "Máquina {$maquina->identificacao} atualizada com sucesso.");
    }

    public function destroy(Laboratorio $laboratorio, Maquina $maquina): RedirectResponse
    {
        abort_unless($maquina->laboratorio_id === $laboratorio->id, 404);

        $identificacao = $maquina->identificacao;
        $maquina->delete();

        return redirect()
            ->route('laboratorios.maquinas.index', $laboratorio)
            ->with('success', "Máquina {$identificacao} removida com sucesso.");
    }
}
