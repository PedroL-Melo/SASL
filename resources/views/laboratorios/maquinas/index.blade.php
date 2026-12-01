<x-app-layout>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('laboratorios.index') }}" class="text-gray-500 hover:text-gray-800 text-sm inline-flex items-center gap-1 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Voltar para Laboratórios
            </a>
            <h2 class="text-2xl font-bold text-gray-800">Máquinas — {{ $laboratorio->nome }}</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Configuração padrão: <strong>{{ $laboratorio->especificacoes_padrao }}</strong> •
                {{ $maquinas->where('status', 'disponivel')->count() }} de {{ $maquinas->count() }} disponíveis
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulário para adicionar nova máquina --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-base font-bold text-gray-800 mb-4">+ Nova Máquina</h3>
        <form action="{{ route('laboratorios.maquinas.store', $laboratorio) }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
            @csrf
            <div>
                <label for="identificacao" class="block text-xs font-medium text-gray-800 mb-1">Identificação</label>
                <input id="identificacao" type="text" name="identificacao" value="{{ old('identificacao') }}" placeholder="PC-26" required class="w-full rounded-lg border-gray-400 text-sm focus:border-[#496b3f] focus:ring-[#496b3f]">
            </div>
            <div>
                <label for="processador" class="block text-xs font-medium text-gray-800 mb-1">Processador</label>
                <input id="processador" type="text" name="processador" value="{{ old('processador', 'Intel Core i5') }}" required class="w-full rounded-lg border-gray-400 text-sm focus:border-[#496b3f] focus:ring-[#496b3f]">
            </div>
            <div>
                <label for="placa_video" class="block text-xs font-medium text-gray-800 mb-1">Placa de Vídeo</label>
                <input id="placa_video" type="text" name="placa_video" value="{{ old('placa_video', 'NVIDIA RTX 3050') }}" required class="w-full rounded-lg border-gray-400 text-sm focus:border-[#496b3f] focus:ring-[#496b3f]">
            </div>
            <div>
                <label for="memoria_ram" class="block text-xs font-medium text-gray-800 mb-1">Memória RAM</label>
                <input id="memoria_ram" type="text" name="memoria_ram" value="{{ old('memoria_ram', '16GB') }}" required class="w-full rounded-lg border-gray-400 text-sm focus:border-[#496b3f] focus:ring-[#496b3f]">
            </div>
            <div>
                <label for="status_maquina" class="block text-xs font-medium text-gray-800 mb-1">Status</label>
                <select id="status_maquina" name="status" class="w-full rounded-lg border-gray-400 text-sm focus:border-[#496b3f] focus:ring-[#496b3f]">
                    <option value="disponivel">Disponível</option>
                    <option value="em_manutencao">Em Manutenção</option>
                    <option value="indisponivel">Indisponível</option>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-[#76A068] hover:bg-[#608754] text-white font-bold px-4 py-2 rounded-lg text-sm transition-colors">
                    Adicionar
                </button>
            </div>
        </form>
    </div>

    {{-- Tabela de máquinas --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 text-sm">
                    <th class="p-4 font-semibold">Identificação</th>
                    <th class="p-4 font-semibold">Configuração</th>
                    <th class="p-4 font-semibold">Status</th>
                    <th class="p-4 font-semibold">Observações</th>
                    <th class="p-4 font-semibold text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($maquinas as $maquina)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors text-sm">
                        <td class="p-4 font-bold text-gray-800">{{ $maquina->identificacao }}</td>
                        <td class="p-4 text-gray-600">{{ $maquina->processador }} • {{ $maquina->placa_video }} • {{ $maquina->memoria_ram }}</td>
                        <td class="p-4">
                            <form action="{{ route('laboratorios.maquinas.update', [$laboratorio, $maquina]) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-lg border-gray-300 text-xs focus:border-[#76A068] focus:ring-[#76A068]">
                                    <option value="disponivel" {{ $maquina->status === 'disponivel' ? 'selected' : '' }}>Disponível</option>
                                    <option value="em_manutencao" {{ $maquina->status === 'em_manutencao' ? 'selected' : '' }}>Em Manutenção</option>
                                    <option value="indisponivel" {{ $maquina->status === 'indisponivel' ? 'selected' : '' }}>Indisponível</option>
                                </select>
                                <input type="text" name="observacoes" value="{{ $maquina->observacoes }}" placeholder="Obs..." class="rounded-lg border-gray-300 text-xs w-36 focus:border-[#76A068] focus:ring-[#76A068]">
                                <button type="submit" class="px-2.5 py-1 bg-[#76A068] hover:bg-[#608754] text-white text-xs font-semibold rounded-lg">
                                    Salvar
                                </button>
                            </form>
                        </td>
                        <td class="p-4 text-xs text-gray-500">{{ $maquina->observacoes ?: '—' }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('laboratorios.maquinas.destroy', [$laboratorio, $maquina]) }}" method="POST" class="inline" onsubmit="return confirm('Remover esta máquina?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">Nenhuma máquina cadastrada neste laboratório.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
