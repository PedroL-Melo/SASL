<x-app-layout>
    <div class="mb-6">
        <a href="{{ route('agendamentos.index') }}" class="text-gray-500 hover:text-gray-800 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Voltar para Agendamentos
        </a>
    </div>

    @if($errors->any())
        <div role="alert" aria-live="assertive" class="mb-6 p-4 bg-red-50 border border-red-300 text-red-800 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $espacos = collect($salas)->map(fn ($s) => [
            'id' => $s->id,
            'tipo' => 'sala',
            'nome' => $s->nome,
            'capacidade' => $s->capacidade,
            'bloco' => $s->bloco,
            'piso' => $s->piso,
            'especificacoes' => null,
            'maquinas' => [],
        ])->concat(
            collect($laboratorios)->map(fn ($l) => [
                'id' => $l->id,
                'tipo' => 'laboratorio',
                'nome' => $l->nome,
                'capacidade' => $l->capacidade,
                'bloco' => $l->bloco,
                'piso' => $l->piso,
                'especificacoes' => $l->especificacoes_padrao,
                'maquinas' => $l->maquinas->map(fn ($m) => [
                    'id' => $m->id,
                    'identificacao' => $m->identificacao,
                    'processador' => $m->processador,
                    'placa_video' => $m->placa_video,
                    'memoria_ram' => $m->memoria_ram,
                    'status' => $m->status,
                    'observacoes' => $m->observacoes,
                    'tem_chamado_ativo' => $m->manutencaoAtiva !== null,
                    'reportar_url' => route('manutencoes.store', $m),
                ])->values()->all(),
            ])
        )->values();

        $initialTipo = request('laboratorio_id') || old('laboratorio_id') ? 'laboratorio' : (request('sala_id') || old('sala_id') ? 'sala' : '');
        $initialId = (int) (old('laboratorio_id') ?: request('laboratorio_id') ?: old('sala_id') ?: request('sala_id') ?: 0);
        $initialData = old('data', now()->format('Y-m-d'));
    @endphp

    <div
        x-data="agendamentoCalendario({
            espacos: @js($espacos),
            disponibilidadeUrl: '{{ route('agendamentos.disponibilidade') }}',
            initialTipo: '{{ $initialTipo }}',
            initialId: {{ $initialId }},
            initialData: '{{ $initialData }}'
        })"
        x-init="init()"
        class="space-y-6"
    >
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Solicitar novo agendamento</h1>
            <p class="text-sm text-slate-600 mt-1">Escolha uma sala ou laboratório, selecione a data e clique nos horários disponíveis</p>
        </div>

        {{-- 1. Seleção do Espaço com Capacidade Visível --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">1. Selecione o espaço</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                <template x-for="espaco in espacos" :key="espaco.tipo + '-' + espaco.id">
                    <button
                        type="button"
                        @click="selecionarEspaco(espaco)"
                        :class="isEspacoSelecionado(espaco)
                            ? 'border-green-800 bg-green-50 ring-2 ring-green-800'
                            : 'border-slate-200 bg-white hover:border-slate-400'"
                        class="text-left p-4 rounded-xl border transition-all flex flex-col justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span
                                    class="text-xs font-medium text-slate-500"
                                    x-text="espaco.tipo === 'sala' ? 'Sala' : 'Laboratório'"
                                ></span>
                            </div>
                            <div class="font-semibold text-slate-900 text-sm" x-text="espaco.nome"></div>
                            <div class="text-xs text-slate-500 mt-0.5" x-text="'Bloco ' + espaco.bloco + ' • ' + (espaco.piso === 0 ? 'Térreo' : espaco.piso + 'º andar')"></div>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-slate-100 space-y-1">
                            <div class="font-mono tabular-nums text-xs font-medium text-slate-700" x-text="'Capacidade: ' + espaco.capacidade + ' alunos'"></div>
                            <template x-if="espaco.tipo === 'laboratorio' && espaco.especificacoes">
                                <div class="font-mono text-[11px] text-slate-600" x-text="espaco.especificacoes"></div>
                            </template>
                            <template x-if="espaco.tipo === 'laboratorio' && espaco.maquinas.length > 0">
                                <div class="font-mono tabular-nums text-[11px] text-green-800" x-text="espaco.maquinas.filter(m => m.status === 'disponivel').length + ' de ' + espaco.maquinas.length + ' máquinas disponíveis'"></div>
                            </template>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        {{-- 2. Calendário Interativo e Grade de Horários --}}
        <div x-show="espacoSelecionado" x-cloak class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
            {{-- Cabeçalho do Espaço Selecionado --}}
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-gray-100">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wide text-[#608754]" x-text="espacoSelecionado?.tipo === 'sala' ? 'Sala Selecionada' : 'Laboratório Selecionado'"></div>
                    <h3 class="text-xl font-bold text-gray-900" x-text="espacoSelecionado?.nome"></h3>
                    <p class="text-sm text-gray-600 mt-0.5">
                        <span x-text="'Capacidade: ' + (espacoSelecionado?.capacidade ?? 0) + ' alunos'"></span>
                        •
                        <span x-text="'Bloco ' + (espacoSelecionado?.bloco ?? '') + ' - ' + (espacoSelecionado?.piso === 0 ? 'Térreo' : (espacoSelecionado?.piso ?? '') + 'º andar')"></span>
                    </p>
                    <template x-if="espacoSelecionado?.tipo === 'laboratorio' && espacoSelecionado?.especificacoes">
                        <p class="text-xs font-semibold text-purple-700 mt-1" x-text="'Configuração padrão: ' + espacoSelecionado.especificacoes"></p>
                    </template>
                </div>

                <div class="flex items-center gap-3">
                    <label for="data_calendario" class="text-sm font-medium text-gray-700">Data:</label>
                    <input
                        id="data_calendario"
                        type="date"
                        x-model="data"
                        @change="carregarDisponibilidade()"
                        class="rounded-lg border-gray-300 text-sm focus:border-[#76A068] focus:ring-[#76A068]"
                    >
                </div>
            </div>

            {{-- Inventário de Máquinas (apenas para Laboratórios) --}}
            <div x-show="espacoSelecionado?.tipo === 'laboratorio' && (espacoSelecionado?.maquinas?.length ?? 0) > 0" x-data="{ mostrarMaquinas: false, modalAberto: false, maquinaAlvo: null }" class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="text-sm font-medium text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>
                            Inventário de máquinas:
                            <span class="font-mono tabular-nums text-green-800 font-semibold" x-text="(espacoSelecionado?.maquinas ?? []).filter(m => m.status === 'disponivel').length"></span>
                            de
                            <span class="font-mono tabular-nums font-semibold" x-text="(espacoSelecionado?.maquinas ?? []).length"></span>
                            disponíveis
                        </span>
                    </div>
                    <button type="button" @click="mostrarMaquinas = !mostrarMaquinas" class="text-xs font-medium text-green-800 hover:text-green-900 underline underline-offset-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 rounded">
                        <span x-text="mostrarMaquinas ? 'Ocultar máquinas' : 'Ver lista de máquinas'"></span>
                    </button>
                </div>

                <div x-show="mostrarMaquinas" x-cloak class="mt-3 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
                    <template x-for="m in (espacoSelecionado?.maquinas ?? [])" :key="m.identificacao">
                        <div
                            :class="m.status === 'disponivel'
                                ? 'bg-white border-slate-200 text-slate-900'
                                : (m.status === 'em_manutencao' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-red-50 border-red-200 text-red-900')"
                            class="p-2.5 rounded-lg border text-xs flex flex-col justify-between gap-1.5"
                        >
                            <div>
                                <div class="font-mono tabular-nums font-semibold" x-text="m.identificacao"></div>
                                <div class="text-[11px] inline-flex items-center gap-1 mt-0.5">
                                    <span :class="m.status === 'disponivel' ? 'bg-green-700' : (m.status === 'em_manutencao' ? 'bg-amber-600' : 'bg-red-700')" class="w-1.5 h-1.5 rounded-full" aria-hidden="true"></span>
                                    <span x-text="m.status === 'disponivel' ? 'Disponível' : (m.status === 'em_manutencao' ? 'Manutenção' : 'Indisponível')"></span>
                                </div>
                            </div>
                            <template x-if="m.tem_chamado_ativo">
                                <span class="text-[11px] font-medium text-amber-800">Chamado aberto</span>
                            </template>
                            <template x-if="!m.tem_chamado_ativo">
                                <button
                                    type="button"
                                    @click="maquinaAlvo = m; modalAberto = true"
                                    class="text-[11px] font-medium underline underline-offset-2 text-left text-slate-600 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 rounded"
                                >
                                    Reportar defeito
                                </button>
                            </template>
                        </div>
                    </template>
                </div>

                {{-- Modal para abrir chamado de manutenção --}}
                <div
                    x-show="modalAberto"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="titulo-modal-defeito"
                    @keydown.escape.window="if (modalAberto) { modalAberto = false; $nextTick(() => $el.previousElementSibling?.querySelector('button')?.focus()); }"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4"
                >
                    <div @click.away="modalAberto = false" class="bg-white rounded-xl shadow-lg p-6 max-w-md w-full">
                        <h4 id="titulo-modal-defeito" class="text-lg font-bold text-gray-900 mb-1">Reportar Defeito</h4>
                        <p class="text-xs text-gray-600 mb-4">
                            Máquina: <strong x-text="maquinaAlvo?.identificacao"></strong> (<span x-text="espacoSelecionado?.nome"></span>)
                        </p>
                        <form :action="maquinaAlvo?.reportar_url" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="descricao_problema" class="block text-xs font-medium text-gray-800 mb-1">Descreva o problema encontrado</label>
                                <textarea id="descricao_problema" name="descricao_problema" rows="3" required minlength="5" placeholder="Ex: Monitor não liga, teclado com tecla faltando..." class="w-full rounded-lg border-gray-400 text-sm focus:border-[#496b3f] focus:ring-[#496b3f]"></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="modalAberto = false" class="px-4 py-2 text-xs font-semibold bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f]">
                                    Cancelar
                                </button>
                                <button type="submit" class="px-4 py-2 text-xs font-semibold bg-red-700 text-white rounded-lg hover:bg-red-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-700">
                                    Enviar Chamado
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Navegação rápida pelos próximos 7 dias --}}
            <div class="flex flex-wrap gap-2">
                <template x-for="dia in diasSemana" :key="dia.valor">
                    <button
                        type="button"
                        @click="data = dia.valor; carregarDisponibilidade()"
                        :class="data === dia.valor
                            ? 'bg-[#76A068] text-white border-[#76A068]'
                            : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100'"
                        class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition-colors"
                        x-text="dia.label"
                    ></button>
                </template>
            </div>

            {{-- Legenda --}}
            <div class="flex flex-wrap gap-4 text-xs text-gray-600">
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-green-100 border border-green-400"></span> Disponível</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#76A068]"></span> Selecionado</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-yellow-100 border border-yellow-400"></span> Pendente</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-red-100 border border-red-400"></span> Ocupado</span>
            </div>

            {{-- Estado de carregamento --}}
            <div x-show="carregando" role="status" aria-live="polite" class="py-8 text-center text-sm text-gray-600">
                Carregando horários disponíveis...
            </div>

            {{-- Grade de Horários por Turno --}}
            <div x-show="!carregando" aria-live="polite" class="space-y-5">
                <template x-for="turno in turnos" :key="turno.nome">
                    <div>
                        <h4 class="text-sm font-bold text-gray-800 mb-2" x-text="turno.nome"></h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                            <template x-for="slot in turno.horarios" :key="slot.valor">
                                <button
                                    type="button"
                                    :disabled="slot.status !== 'disponivel'"
                                    :aria-pressed="horariosSelecionados.includes(slot.valor).toString()"
                                    :aria-label="slot.label + ' — ' + rotuloStatus(slot) + (slot.status === 'disponivel' ? ' — clique para selecionar' : '')"
                                    @click="toggleHorario(slot)"
                                    :class="classeSlot(slot)"
                                    class="p-3 rounded-xl border text-center transition-all flex flex-col items-center justify-center gap-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 focus-visible:ring-offset-2"
                                >
                                    <span class="font-mono tabular-nums text-sm font-medium" x-text="slot.label"></span>
                                    <span class="text-xs font-medium inline-flex items-center gap-1.5">
                                        <span :class="slot.status === 'disponivel' ? (horariosSelecionados.includes(slot.valor) ? 'bg-white' : 'bg-green-700') : (slot.status === 'pendente' ? 'bg-amber-600' : 'bg-red-700')" class="w-1.5 h-1.5 rounded-full" aria-hidden="true"></span>
                                        <span x-text="rotuloStatus(slot)"></span>
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Formulário de confirmação --}}
            <form action="{{ route('agendamentos.store') }}" method="POST" class="pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
                @csrf
                <input type="hidden" name="sala_id" :value="espacoSelecionado?.tipo === 'sala' ? espacoSelecionado.id : ''">
                <input type="hidden" name="laboratorio_id" :value="espacoSelecionado?.tipo === 'laboratorio' ? espacoSelecionado.id : ''">
                <input type="hidden" name="data" :value="data">

                <template x-for="horario in horariosSelecionados" :key="horario">
                    <input type="hidden" name="horarios[]" :value="horario">
                </template>

                <div class="text-sm text-gray-600">
                    <span x-show="horariosSelecionados.length === 0">Clique em um ou mais horários disponíveis para solicitar a reserva.</span>
                    <span x-show="horariosSelecionados.length > 0" class="font-semibold text-gray-800">
                        Horários selecionados (<span x-text="horariosSelecionados.length"></span>):
                        <span class="text-[#608754]" x-text="horariosSelecionados.join(', ')"></span>
                    </span>
                </div>

                <button
                    type="submit"
                    :disabled="horariosSelecionados.length === 0"
                    :class="horariosSelecionados.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#608754]'"
                    class="bg-[#76A068] text-white font-bold px-6 py-2.5 rounded-lg transition-colors text-sm"
                >
                    Confirmar Agendamento
                </button>
            </form>
        </div>
    </div>

    <script>
        function agendamentoCalendario(config) {
            return {
                espacos: config.espacos,
                disponibilidadeUrl: config.disponibilidadeUrl,
                espacoSelecionado: null,
                data: config.initialData,
                turnos: [],
                horariosSelecionados: [],
                carregando: false,
                diasSemana: [],

                init() {
                    this.gerarDiasSemana();

                    if (config.initialTipo && config.initialId) {
                        const encontrado = this.espacos.find(
                            (e) => e.tipo === config.initialTipo && Number(e.id) === Number(config.initialId)
                        );
                        if (encontrado) {
                            this.selecionarEspaco(encontrado);
                        }
                    }
                },

                gerarDiasSemana() {
                    const nomes = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
                    const hoje = new Date();
                    const lista = [];
                    for (let i = 0; i < 7; i++) {
                        const d = new Date(hoje);
                        d.setDate(hoje.getDate() + i);
                        const yyyy = d.getFullYear();
                        const mm = String(d.getMonth() + 1).padStart(2, '0');
                        const dd = String(d.getDate()).padStart(2, '0');
                        lista.push({
                            valor: `${yyyy}-${mm}-${dd}`,
                            label: `${nomes[d.getDay()]} ${dd}/${mm}`,
                        });
                    }
                    this.diasSemana = lista;
                },

                isEspacoSelecionado(espaco) {
                    return this.espacoSelecionado &&
                        this.espacoSelecionado.tipo === espaco.tipo &&
                        this.espacoSelecionado.id === espaco.id;
                },

                selecionarEspaco(espaco) {
                    this.espacoSelecionado = espaco;
                    this.horariosSelecionados = [];
                    this.carregarDisponibilidade();
                },

                async carregarDisponibilidade() {
                    if (!this.espacoSelecionado || !this.data) return;

                    this.carregando = true;
                    this.horariosSelecionados = [];

                    const params = new URLSearchParams({
                        tipo: this.espacoSelecionado.tipo,
                        espaco_id: this.espacoSelecionado.id,
                        data: this.data,
                    });

                    try {
                        const res = await fetch(`${this.disponibilidadeUrl}?${params.toString()}`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        if (res.ok) {
                            const json = await res.json();
                            this.turnos = json.turnos || [];
                        }
                    } finally {
                        this.carregando = false;
                    }
                },

                toggleHorario(slot) {
                    if (slot.status !== 'disponivel') return;

                    const idx = this.horariosSelecionados.indexOf(slot.valor);
                    if (idx === -1) {
                        this.horariosSelecionados.push(slot.valor);
                    } else {
                        this.horariosSelecionados.splice(idx, 1);
                    }
                },

                classeSlot(slot) {
                    if (slot.status === 'aprovado') {
                        return 'bg-red-50 border-red-200 text-red-600 cursor-not-allowed opacity-80';
                    }
                    if (slot.status === 'pendente') {
                        return 'bg-yellow-50 border-yellow-200 text-yellow-700 cursor-not-allowed opacity-85';
                    }
                    if (this.horariosSelecionados.includes(slot.valor)) {
                        return 'bg-green-800 border-green-900 text-white shadow-sm';
                    }
                    return 'bg-white border-slate-300 text-slate-900 hover:border-green-800 hover:bg-green-50/50 cursor-pointer';
                },

                rotuloStatus(slot) {
                    if (slot.status === 'aprovado') return 'Ocupado';
                    if (slot.status === 'pendente') return 'Pendente';
                    if (this.horariosSelecionados.includes(slot.valor)) return 'Selecionado';
                    return 'Disponível';
                },
            };
        }
    </script>
</x-app-layout>
