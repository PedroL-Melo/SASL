<x-app-layout>
  <div class="mb-6">
    <h1 class="text-2xl font-semibold text-slate-900">Meus chamados de manutenção</h1>
    <p class="text-sm text-slate-600 mt-0.5">Acompanhe o andamento dos defeitos reportados nas máquinas</p>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs">
          <th class="px-4 py-3 font-medium">Laboratório / Máquina</th>
          <th class="px-4 py-3 font-medium">Problema relatado</th>
          <th class="px-4 py-3 font-medium">Status</th>
          <th class="px-4 py-3 font-medium">Retorno do gestor</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($manutencoes as $manutencao)
          <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3.5">
              <div class="font-medium text-slate-900">{{ $manutencao->maquina->laboratorio->nome ?? '-' }}</div>
              <div class="font-mono tabular-nums text-xs text-slate-500">{{ $manutencao->maquina->identificacao ?? '-' }} • {{ $manutencao->created_at->format('d/m/Y H:i') }}</div>
            </td>
            <td class="px-4 py-3.5 text-slate-700">{{ $manutencao->descricao_problema }}</td>
            <td class="px-4 py-3.5">
              @if($manutencao->status === 'aberta')
                <x-status-badge variant="warning">Aberta</x-status-badge>
              @elseif($manutencao->status === 'em_andamento')
                <x-status-badge variant="info">Em andamento</x-status-badge>
              @elseif($manutencao->status === 'concluida')
                <x-status-badge variant="success">Concluída</x-status-badge>
              @else
                <x-status-badge variant="danger">Cancelada</x-status-badge>
              @endif
            </td>
            <td class="px-4 py-3.5 text-slate-600 text-xs">{{ $manutencao->observacao_gestor ?: 'Aguardando retorno' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="p-8 text-center text-slate-500">Você ainda não abriu nenhum chamado de manutenção.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
