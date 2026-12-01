<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Meus Chamados de Manutenção</h2>
            <p class="text-sm text-gray-500 mt-1">Acompanhe o status dos defeitos reportados nas máquinas dos laboratórios.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 text-sm">
                    <th class="p-4 font-semibold">Laboratório / Máquina</th>
                    <th class="p-4 font-semibold">Problema Relatado</th>
                    <th class="p-4 font-semibold">Status</th>
                    <th class="p-4 font-semibold">Retorno do Gestor</th>
                </tr>
            </thead>
            <tbody>
                @forelse($manutencoes as $manutencao)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors text-sm">
                        <td class="p-4">
                            <div class="font-bold text-gray-800">{{ $manutencao->maquina->laboratorio->nome ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $manutencao->maquina->identificacao ?? '-' }} • {{ $manutencao->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="p-4 text-gray-700">{{ $manutencao->descricao_problema }}</td>
                        <td class="p-4">
                            @if($manutencao->status === 'aberta')
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold uppercase">Aberta</span>
                            @elseif($manutencao->status === 'em_andamento')
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold uppercase">Em Andamento</span>
                            @elseif($manutencao->status === 'concluida')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase">Concluída</span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold uppercase">Cancelada</span>
                            @endif
                        </td>
                        <td class="p-4 text-gray-600 text-xs">{{ $manutencao->observacao_gestor ?: 'Aguardando retorno...' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Você ainda não abriu nenhum chamado de manutenção.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
