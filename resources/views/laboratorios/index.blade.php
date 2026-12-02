<x-app-layout>
  <div class="mb-6 flex space-x-4 border-b border-slate-200">
    <a href="{{ route('salas.index') }}" class="py-2.5 px-3 text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">Salas</a>
    <a href="{{ route('laboratorios.index') }}" class="py-2.5 px-3 text-sm font-medium border-b-2 border-green-800 text-slate-900">Laboratórios</a>
  </div>

  <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-semibold text-slate-900">Laboratórios</h1>
      <p class="text-sm text-slate-600 mt-0.5">Gerencie laboratórios, especificações e inventário de máquinas</p>
    </div>
    <a href="{{ route('laboratorios.create') }}" class="bg-green-800 hover:bg-green-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-800">
      Novo laboratório
    </a>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs">
          <th class="px-4 py-3 font-medium">Nome</th>
          <th class="px-4 py-3 font-medium">Localização</th>
          <th class="px-4 py-3 font-medium">Capacidade</th>
          <th class="px-4 py-3 font-medium">Especificações</th>
          <th class="px-4 py-3 font-medium">Status</th>
          <th class="px-4 py-3 font-medium text-right">Ações</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($laboratorios as $lab)
          <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3.5 text-slate-900 font-medium">{{ $lab->nome }}</td>
            <td class="px-4 py-3.5 text-slate-600">Bloco {{ $lab->bloco }} • {{ $lab->piso === 0 ? 'Térreo' : $lab->piso . 'º andar' }}</td>
            <td class="px-4 py-3.5 text-slate-700 font-mono tabular-nums">{{ $lab->capacidade }} alunos</td>
            <td class="px-4 py-3.5 text-slate-600 font-mono text-xs">{{ $lab->especificacoes_padrao }}</td>
            <td class="px-4 py-3.5">
              @if($lab->status_laboratorio === 'disponivel')
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-green-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-green-700" aria-hidden="true"></span>Disponível</span>
              @elseif($lab->status_laboratorio === 'manutencao')
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-amber-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>Manutenção</span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-red-200 bg-red-50 text-red-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-red-700" aria-hidden="true"></span>Inativo</span>
              @endif
            </td>
            <td class="px-4 py-3.5 text-right space-x-3">
              <a href="{{ route('laboratorios.maquinas.index', $lab) }}" class="text-green-800 hover:text-green-900 font-medium text-xs underline underline-offset-2">Máquinas</a>
              <a href="{{ route('laboratorios.edit', $lab) }}" class="text-slate-700 hover:text-slate-900 font-medium text-xs underline underline-offset-2">Editar</a>
              <form action="{{ route('laboratorios.destroy', $lab) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja apagar este laboratório?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-700 hover:text-red-900 font-medium text-xs underline underline-offset-2">Excluir</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="p-8 text-center text-slate-500">Nenhum laboratório cadastrado.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
