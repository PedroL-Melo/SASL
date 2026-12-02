<x-app-layout>
  <div class="mb-6">
    <h1 class="text-2xl font-semibold text-slate-900">Painel de manutenções</h1>
    <p class="text-sm text-slate-600 mt-0.5">Gerencie os chamados de manutenção das máquinas dos laboratórios</p>
  </div>

  {{-- Filtros --}}
  <form method="GET" action="{{ route('manutencoes.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
      <label for="laboratorio_id" class="block text-xs font-medium text-slate-700 mb-1">Laboratório</label>
      <select name="laboratorio_id" id="laboratorio_id" class="rounded-lg border-slate-300 text-sm text-slate-800 focus:border-green-800 focus:ring-green-800">
        <option value="">Todos os laboratórios</option>
        @foreach($laboratorios as $lab)
          <option value="{{ $lab->id }}" {{ request('laboratorio_id') == $lab->id ? 'selected' : '' }}>{{ $lab->nome }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label for="status" class="block text-xs font-medium text-slate-700 mb-1">Status</label>
      <select name="status" id="status" class="rounded-lg border-slate-300 text-sm text-slate-800 focus:border-green-800 focus:ring-green-800">
        <option value="">Todos os status</option>
        <option value="aberta" {{ request('status') === 'aberta' ? 'selected' : '' }}>Aberta</option>
        <option value="em_andamento" {{ request('status') === 'em_andamento' ? 'selected' : '' }}>Em andamento</option>
        <option value="concluida" {{ request('status') === 'concluida' ? 'selected' : '' }}>Concluída</option>
        <option value="cancelada" {{ request('status') === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
      </select>
    </div>

    <button type="submit" class="px-4 py-2 bg-green-800 hover:bg-green-900 text-white text-sm font-medium rounded-lg transition-colors">
      Filtrar
    </button>

    @if(request()->hasAny(['laboratorio_id', 'status']))
      <a href="{{ route('manutencoes.index') }}" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900">Limpar</a>
    @endif
  </form>

  {{-- Tabela de Chamados --}}
  <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs">
          <th class="px-4 py-3 font-medium">Laboratório / Máquina</th>
          <th class="px-4 py-3 font-medium">Solicitante</th>
          <th class="px-4 py-3 font-medium">Problema relatado</th>
          <th class="px-4 py-3 font-medium">Status e solução</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($manutencoes as $manutencao)
          <tr class="hover:bg-slate-50 transition-colors align-top">
            <td class="px-4 py-3.5">
              <div class="font-medium text-slate-900">{{ $manutencao->maquina->laboratorio->nome ?? '-' }}</div>
              <div class="font-mono tabular-nums text-xs text-slate-500">{{ $manutencao->maquina->identificacao ?? '-' }}</div>
            </td>
            <td class="px-4 py-3.5 text-slate-700">
              <div>{{ $manutencao->user->name ?? '-' }}</div>
              <div class="font-mono tabular-nums text-xs text-slate-500">{{ $manutencao->created_at->format('d/m/Y H:i') }}</div>
            </td>
            <td class="px-4 py-3.5 text-slate-700 max-w-xs">{{ $manutencao->descricao_problema }}</td>
            <td class="px-4 py-3.5">
              <form action="{{ route('manutencoes.update', $manutencao) }}" method="POST" class="flex flex-wrap items-center gap-2">
                @csrf
                @method('PATCH')
                <label for="status-{{ $manutencao->id }}" class="sr-only">Status do chamado</label>
                <select id="status-{{ $manutencao->id }}" name="status" class="rounded-lg border-slate-300 text-xs text-slate-800 focus:border-green-800 focus:ring-green-800">
                  <option value="aberta" {{ $manutencao->status === 'aberta' ? 'selected' : '' }}>Aberta</option>
                  <option value="em_andamento" {{ $manutencao->status === 'em_andamento' ? 'selected' : '' }}>Em andamento</option>
                  <option value="concluida" {{ $manutencao->status === 'concluida' ? 'selected' : '' }}>Concluída</option>
                  <option value="cancelada" {{ $manutencao->status === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
                <label for="obs-{{ $manutencao->id }}" class="sr-only">Observação do gestor</label>
                <input id="obs-{{ $manutencao->id }}" type="text" name="observacao_gestor" value="{{ $manutencao->observacao_gestor }}" placeholder="Observação ou solução" class="rounded-lg border-slate-300 text-xs w-48 focus:border-green-800 focus:ring-green-800">
                <button type="submit" class="px-3 py-1.5 bg-green-800 hover:bg-green-900 text-white text-xs font-medium rounded-lg transition-colors">
                  Salvar
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="p-8 text-center text-slate-500">Nenhum chamado de manutenção encontrado.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
