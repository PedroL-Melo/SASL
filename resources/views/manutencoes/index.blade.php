<x-app-layout>
    <div class="mb-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Painel de Manutenções</h2>
            <p class="text-sm text-gray-500 mt-1">Gerencie os chamados de manutenção das máquinas dos laboratórios.</p>
        </div>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('manutencoes.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label for="laboratorio_id" class="block text-xs font-medium text-gray-700 mb-1">Laboratório</label>
            <select name="laboratorio_id" id="laboratorio_id" class="rounded-lg border-gray-300 text-sm focus:border-[#76A068] focus:ring-[#76A068]">
                <option value="">Todos os laboratórios</option>
                @foreach($laboratorios as $lab)
                    <option value="{{ $lab->id }}" {{ request('laboratorio_id') == $lab->id ? 'selected' : '' }}>{{ $lab->nome }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="rounded-lg border-gray-300 text-sm focus:border-[#76A068] focus:ring-[#76A068]">
                <option value="">Todos os status</option>
                <option value="aberta" {{ request('status') === 'aberta' ? 'selected' : '' }}>Aberta</option>
                <option value="em_andamento" {{ request('status') === 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                <option value="concluida" {{ request('status') === 'concluida' ? 'selected' : '' }}>Concluída</option>
                <option value="cancelada" {{ request('status') === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
            </select>
        </div>

        <button type="submit" class="px-4 py-2 bg-[#76A068] hover:bg-[#608754] text-white text-sm font-semibold rounded-lg transition-colors">
            Filtrar
        </button>

        @if(request()->hasAny(['laboratorio_id', 'status']))
            <a href="{{ route('manutencoes.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900">Limpar</a>
        @endif
    </form>

    {{-- Tabela de Chamados --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 text-sm">
                    <th class="p-4 font-semibold">Laboratório / Máquina</th>
                    <th class="p-4 font-semibold">Solicitante</th>
                    <th class="p-4 font-semibold">Problema Relatado</th>
                    <th class="p-4 font-semibold">Status &amp; Solução</th>
                </tr>
            </thead>
            <tbody>
                @forelse($manutencoes as $manutencao)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors text-sm align-top">
                        <td class="p-4">
                            <div class="font-bold text-gray-800">{{ $manutencao->maquina->laboratorio->nome ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $manutencao->maquina->identificacao ?? '-' }}</div>
                        </td>
                        <td class="p-4 text-gray-700">
                            <div>{{ $manutencao->user->name ?? '-' }}</div>
                            <div class="text-xs text-gray-400">{{ $manutencao->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="p-4 text-gray-700 max-w-xs">{{ $manutencao->descricao_problema }}</td>
                        <td class="p-4">
                            <form action="{{ route('manutencoes.update', $manutencao) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-lg border-gray-300 text-xs focus:border-[#76A068] focus:ring-[#76A068]">
                                    <option value="aberta" {{ $manutencao->status === 'aberta' ? 'selected' : '' }}>Aberta</option>
                                    <option value="em_andamento" {{ $manutencao->status === 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                    <option value="concluida" {{ $manutencao->status === 'concluida' ? 'selected' : '' }}>Concluída</option>
                                    <option value="cancelada" {{ $manutencao->status === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                </select>
                                <input type="text" name="observacao_gestor" value="{{ $manutencao->observacao_gestor }}" placeholder="Observação / solução..." class="rounded-lg border-gray-300 text-xs w-48 focus:border-[#76A068] focus:ring-[#76A068]">
                                <button type="submit" class="px-3 py-1.5 bg-[#76A068] hover:bg-[#608754] text-white text-xs font-semibold rounded-lg">
                                    Salvar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Nenhum chamado de manutenção encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
