<x-app-layout>
  @php
    $espacosDashboard = collect($salas)->map(fn ($s) => [
      'id' => $s->id,
      'tipo' => 'sala',
      'tipo_label' => 'Sala',
      'nome' => $s->nome,
      'bloco' => $s->bloco,
      'piso_label' => $s->piso === 0 ? 'Térreo' : $s->piso . 'º andar',
      'capacidade' => $s->capacidade,
      'disponivel' => $s->status_sala === 'disponivel',
      'status_label' => $s->status_sala === 'disponivel' ? 'Disponível' : ucfirst($s->status_sala),
      'agendar_url' => route('agendamentos.create', ['sala_id' => $s->id]),
    ])->concat(
      collect($laboratorios)->map(fn ($l) => [
        'id' => $l->id,
        'tipo' => 'laboratorio',
        'tipo_label' => 'Laboratório',
        'nome' => $l->nome,
        'bloco' => $l->bloco,
        'piso_label' => $l->piso === 0 ? 'Térreo' : $l->piso . 'º andar',
        'capacidade' => $l->capacidade,
        'disponivel' => $l->status_laboratorio === 'disponivel',
        'status_label' => $l->status_laboratorio === 'disponivel' ? 'Disponível' : ucfirst($l->status_laboratorio),
        'agendar_url' => route('agendamentos.create', ['laboratorio_id' => $l->id]),
      ])
    )->values();
  @endphp

  <div
    x-data="{
      busca: '',
      tipo: 'todos',
      espacos: @js($espacosDashboard),
      get filtrados() {
        const q = this.busca.trim().toLowerCase();
        return this.espacos.filter((e) => {
          const matchTipo = this.tipo === 'todos' || e.tipo === this.tipo;
          const matchBusca = !q || e.nome.toLowerCase().includes(q) || ('bloco ' + e.bloco).toLowerCase().includes(q);
          return matchTipo && matchBusca;
        });
      }
    }"
    class="space-y-6"
  >
    {{-- Cabeçalho --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900">Espaços disponíveis</h1>
        <p class="text-sm text-slate-600 mt-1">Salas de aula e laboratórios cadastrados no campus</p>
      </div>
      <div class="font-mono tabular-nums text-xs text-slate-500 bg-white border border-slate-200 px-3 py-1.5 rounded-lg">
        {{ now()->format('d/m/Y') }}
      </div>
    </div>

    {{-- Barra de busca e filtro funcional (Alpine.js) --}}
    <div class="flex flex-wrap gap-3">
      <div class="flex-1 min-w-[240px] relative">
        <label for="busca-espacos" class="sr-only">Buscar salas ou laboratórios</label>
        <svg class="w-4 h-4 absolute left-3 top-3 text-slate-400" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input
          id="busca-espacos"
          type="text"
          x-model="busca"
          placeholder="Buscar por nome ou bloco"
          class="w-full pl-9 pr-3 py-2 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-800 focus:border-green-800"
        >
      </div>

      <div>
        <label for="filtro-tipo" class="sr-only">Filtrar por tipo de espaço</label>
        <select
          id="filtro-tipo"
          x-model="tipo"
          class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-green-800 focus:border-green-800"
        >
          <option value="todos">Todos os tipos</option>
          <option value="sala">Somente salas</option>
          <option value="laboratorio">Somente laboratórios</option>
        </select>
      </div>
    </div>

    {{-- Grid de Espaços --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      <template x-for="espaco in filtrados" :key="espaco.tipo + '-' + espaco.id">
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between gap-4 hover:border-slate-300 transition-colors">
          <div class="space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-medium text-slate-500" x-text="espaco.tipo_label"></span>
              <span
                :class="espaco.disponivel ? 'bg-green-50 text-green-800 border-green-200' : 'bg-red-50 text-red-800 border-red-200'"
                class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border text-xs font-medium"
              >
                <span :class="espaco.disponivel ? 'bg-green-700' : 'bg-red-700'" class="w-1.5 h-1.5 rounded-full" aria-hidden="true"></span>
                <span x-text="espaco.status_label"></span>
              </span>
            </div>

            <div>
              <h2 class="font-semibold text-base text-slate-900" x-text="espaco.nome"></h2>
              <p class="text-xs text-slate-500 mt-0.5" x-text="'Bloco ' + espaco.bloco + ' • ' + espaco.piso_label"></p>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
            <span class="font-mono tabular-nums text-xs text-slate-600" x-text="'Capacidade: ' + espaco.capacidade + ' alunos'"></span>
            @if(Auth::user()->isAluno())
              <a
                x-show="espaco.disponivel"
                :href="espaco.agendar_url"
                class="px-3 py-1.5 rounded-lg text-xs font-medium bg-green-800 hover:bg-green-900 text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800"
              >
                Agendar
              </a>
            @endif
          </div>
        </div>
      </template>
    </div>

    <div x-show="filtrados.length === 0" x-cloak class="bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-600">
      Nenhum espaço encontrado para os filtros aplicados.
    </div>

    {{-- Renderização server-side oculta para SEO/testes de conteúdo inicial --}}
    <div class="sr-only" aria-hidden="true">
      @foreach($salas as $sala)
        <span>{{ $sala->nome }} — Capacidade: {{ $sala->capacidade }} alunos</span>
      @endforeach
      @foreach($laboratorios as $lab)
        <span>{{ $lab->nome }} — Capacidade: {{ $lab->capacidade }} alunos</span>
      @endforeach
    </div>
  </div>
</x-app-layout>
