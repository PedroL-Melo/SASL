<x-app-layout>
  <div class="mb-6 flex space-x-4 border-b border-slate-200">
    <a href="{{ route('salas.index') }}" class="py-2.5 px-3 text-sm font-medium border-b-2 border-green-800 text-slate-900">Salas</a>
    <a href="{{ route('laboratorios.index') }}" class="py-2.5 px-3 text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">Laboratórios</a>
  </div>

  <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-semibold text-slate-900">Salas de aula</h1>
      <p class="text-sm text-slate-600 mt-0.5">Gerencie capacidade, localização e disponibilidade das salas</p>
    </div>
    <a href="{{ route('salas.create') }}" class="bg-green-800 hover:bg-green-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-800">
      Nova sala
    </a>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs">
          <th class="px-4 py-3 font-medium">Nome</th>
          <th class="px-4 py-3 font-medium">Localização</th>
          <th class="px-4 py-3 font-medium">Capacidade</th>
          <th class="px-4 py-3 font-medium">Status</th>
          <th class="px-4 py-3 font-medium text-right">Ações</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($salas as $sala)
          <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3.5 text-slate-900 font-medium">{{ $sala->nome }}</td>
            <td class="px-4 py-3.5 text-slate-600">Bloco {{ $sala->bloco }} • {{ $sala->piso === 0 ? 'Térreo' : $sala->piso . 'º andar' }}</td>
            <td class="px-4 py-3.5 text-slate-700 font-mono tabular-nums">{{ $sala->capacidade }} alunos</td>
            <td class="px-4 py-3.5">
              @if($sala->status_sala === 'disponivel')
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-green-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-green-700" aria-hidden="true"></span>Disponível</span>
              @elseif($sala->status_sala === 'manutencao')
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-amber-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>Manutenção</span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-red-200 bg-red-50 text-red-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-red-700" aria-hidden="true"></span>Inativo</span>
              @endif
            </td>
            <td class="px-4 py-3.5 text-right space-x-3">
              <a href="{{ route('salas.edit', $sala) }}" class="text-slate-700 hover:text-slate-900 font-medium text-xs underline underline-offset-2">Editar</a>
              <form action="{{ route('salas.destroy', $sala) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja apagar esta sala?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-700 hover:text-red-900 font-medium text-xs underline underline-offset-2">Excluir</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="p-8 text-center text-slate-500">Nenhuma sala cadastrada.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
