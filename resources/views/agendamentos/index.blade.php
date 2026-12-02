<x-app-layout>
  <div x-data="{ openCancelModal: false, cancelFormAction: '' }">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">{{ Auth::user()->isAprovador() ? 'Solicitações de agendamento' : 'Minhas reservas' }}</h1>
        <p class="text-sm text-slate-600 mt-0.5">{{ Auth::user()->isAprovador() ? 'Analise e aprove ou rejeite os pedidos de reserva' : 'Acompanhe o status das suas solicitações' }}</p>
      </div>
      @if(Auth::user()->isAluno())
        <a href="{{ route('agendamentos.create') }}" class="bg-green-800 hover:bg-green-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-800">
          Novo agendamento
        </a>
      @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs">
            <th class="px-4 py-3 font-medium">Solicitante</th>
            <th class="px-4 py-3 font-medium">Espaço</th>
            <th class="px-4 py-3 font-medium">Início</th>
            <th class="px-4 py-3 font-medium">Fim</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-4 py-3 font-medium text-right">Ações</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($agendamentos as $agendamento)
            @if(Auth::user()->isAprovador() || $agendamento->user_id === Auth::id())
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-4 py-3.5 text-slate-900 font-medium">{{ $agendamento->user->name ?? 'Desconhecido' }}</td>
                <td class="px-4 py-3.5 text-slate-700">
                  @if($agendamento->sala_id)
                    {{ $agendamento->sala->nome ?? 'Sala removida' }}
                  @elseif($agendamento->laboratorio_id)
                    {{ $agendamento->laboratorio->nome ?? 'Laboratório removido' }}
                  @else
                    —
                  @endif
                </td>
                <td class="px-4 py-3.5 text-slate-600 font-mono tabular-nums text-xs">{{ \Carbon\Carbon::parse($agendamento->data_hora_inicio)->format('d/m/Y H:i') }}</td>
                <td class="px-4 py-3.5 text-slate-600 font-mono tabular-nums text-xs">{{ \Carbon\Carbon::parse($agendamento->data_hora_fim)->format('d/m/Y H:i') }}</td>
                <td class="px-4 py-3.5">
                  @if($agendamento->status_agendamento === 'pendente')
                    <x-status-badge variant="warning">Pendente</x-status-badge>
                  @elseif($agendamento->status_agendamento === 'aprovado')
                    <x-status-badge variant="success">Aprovado</x-status-badge>
                  @elseif($agendamento->status_agendamento === 'concluida')
                    <x-status-badge variant="info">Concluída</x-status-badge>
                  @else
                    <x-status-badge variant="danger">{{ ucfirst($agendamento->status_agendamento) }}</x-status-badge>
                  @endif
                </td>
                <td class="px-4 py-3.5 text-right space-x-3">
                  @if(Auth::user()->isAprovador() && $agendamento->status_agendamento === 'pendente')
                    <form action="{{ route('agendamentos.aprovar', $agendamento) }}" method="POST" class="inline">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="text-green-800 hover:text-green-900 font-medium text-xs underline underline-offset-2">Aprovar</button>
                    </form>
                    <form action="{{ route('agendamentos.rejeitar', $agendamento) }}" method="POST" class="inline">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="text-amber-800 hover:text-amber-900 font-medium text-xs underline underline-offset-2">Rejeitar</button>
                    </form>
                  @endif

                  @if(Auth::user()->isAprovador() || $agendamento->status_agendamento === 'pendente')
                    <a href="{{ route('agendamentos.edit', $agendamento) }}" class="text-slate-700 hover:text-slate-900 font-medium text-xs underline underline-offset-2">Editar</a>
                  @endif

                  @if((Auth::user()->isAprovador() || $agendamento->user_id === Auth::id()) && !in_array($agendamento->status_agendamento, ['cancelado', 'concluida']))
                    <button type="button" @click="openCancelModal = true; cancelFormAction = '{{ route('agendamentos.destroy', $agendamento) }}'" class="text-red-700 hover:text-red-900 font-medium text-xs underline underline-offset-2">
                      Cancelar
                    </button>
                  @endif
                </td>
              </tr>
            @endif
          @empty
            <tr>
              <td colspan="6" class="p-8 text-center text-slate-500">Nenhum agendamento encontrado.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Modal de Cancelamento -->
    <div
      x-show="openCancelModal"
      role="dialog"
      aria-modal="true"
      aria-labelledby="titulo-modal-cancelamento"
      @keydown.escape.window="openCancelModal = false"
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
      style="display: none;"
    >
      <div @click.away="openCancelModal = false" class="bg-white rounded-xl border border-slate-200 shadow-lg p-6 max-w-sm w-full">
        <h2 id="titulo-modal-cancelamento" class="text-base font-semibold text-slate-900 mb-2">Cancelar reserva</h2>
        <p class="text-sm text-slate-600 mb-6">
          Tem certeza que deseja cancelar esta reserva? O espaço será liberado para outros agendamentos.
        </p>
        <div class="flex justify-end gap-2">
          <button type="button" @click="openCancelModal = false" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-lg text-sm font-medium transition-colors">
            Voltar
          </button>
          <form :action="cancelFormAction" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-700 text-white hover:bg-red-800 rounded-lg text-sm font-medium transition-colors">
              Confirmar cancelamento
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
