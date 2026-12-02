<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SASL — Sistema de Agendamento de Salas e Laboratórios | IFAC</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&family=jetbrains-mono:400,500&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    .font-mono { font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace; }
  </style>
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900 min-h-screen flex flex-col">
  <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-green-800 focus:text-white focus:rounded-lg focus:font-medium">
    Pular para o conteúdo principal
  </a>

  <header class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-green-800 rounded-md flex items-center justify-center text-white" aria-hidden="true">
          <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
        <div>
          <span class="font-semibold text-sm text-slate-900">SASL</span>
          <span class="text-xs text-slate-500 ml-1.5">IFAC</span>
        </div>
      </div>

      @if (Route::has('login'))
        <nav aria-label="Navegação principal" class="flex items-center gap-4">
          @auth
            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-green-800 hover:bg-green-900 transition-colors">
              Acessar painel
            </a>
          @else
            <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">
              Entrar
            </a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-green-800 hover:bg-green-900 transition-colors">
                Criar conta
              </a>
            @endif
          @endauth
        </nav>
      @endif
    </div>
  </header>

  <main id="conteudo-principal" tabindex="-1" class="flex-1 max-w-6xl w-full mx-auto px-6 py-16 grid lg:grid-cols-12 gap-12 items-center focus:outline-none">
    <div class="lg:col-span-7 space-y-6">
      <p class="font-mono text-xs uppercase tracking-wider text-green-800 font-medium">Instituto Federal do Acre</p>
      <h1 class="text-3xl sm:text-4xl font-semibold text-slate-900 tracking-tight leading-tight">
        Gestão de salas, laboratórios e horários acadêmicos em um só lugar
      </h1>
      <p class="text-base text-slate-600 leading-relaxed max-w-xl">
        Consulte a disponibilidade em tempo real por bloco de 50 minutos, verifique a capacidade de alunos e o inventário de máquinas de cada laboratório, e acompanhe suas reservas.
      </p>
      <div class="flex flex-wrap items-center gap-3 pt-2">
        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-green-800 hover:bg-green-900 transition-colors">
          Entrar no sistema
        </a>
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-100 transition-colors">
            Solicitar acesso
          </a>
        @endif
      </div>
    </div>

    {{-- Momento visual: grade técnica de horários do SASL --}}
    <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-slate-200 pb-3">
        <div>
          <p class="text-sm font-semibold text-slate-900">Laboratório 1</p>
          <p class="text-xs text-slate-500 font-mono tabular-nums">Bloco B • Térreo • 25 alunos</p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-green-800 bg-green-50 border border-green-200 px-2.5 py-1 rounded-md">
          <span class="w-1.5 h-1.5 rounded-full bg-green-700" aria-hidden="true"></span>
          Disponível
        </span>
      </div>

      <p class="text-xs text-slate-600 font-mono">Intel Core i5 | RTX 3050 | 16GB RAM</p>

      <div class="grid grid-cols-2 gap-2">
        <div class="p-2.5 rounded-lg border border-green-200 bg-green-50/70">
          <div class="font-mono tabular-nums text-xs font-medium text-slate-900">07:00 – 07:50</div>
          <div class="text-[11px] text-green-800 mt-0.5">Disponível</div>
        </div>
        <div class="p-2.5 rounded-lg border border-amber-200 bg-amber-50/70">
          <div class="font-mono tabular-nums text-xs font-medium text-slate-900">07:50 – 08:40</div>
          <div class="text-[11px] text-amber-800 mt-0.5">Pendente</div>
        </div>
        <div class="p-2.5 rounded-lg border border-red-200 bg-red-50/70">
          <div class="font-mono tabular-nums text-xs font-medium text-slate-900">08:40 – 09:30</div>
          <div class="text-[11px] text-red-800 mt-0.5">Ocupado</div>
        </div>
        <div class="p-2.5 rounded-lg border border-green-200 bg-green-50/70">
          <div class="font-mono tabular-nums text-xs font-medium text-slate-900">09:50 – 10:40</div>
          <div class="text-[11px] text-green-800 mt-0.5">Disponível</div>
        </div>
      </div>

      <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-mono tabular-nums">
        <span>PC-01 .. PC-25</span>
        <span>25/25 livres</span>
      </div>
    </div>
  </main>

  <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500">
    {{ date('Y') }} SASL — Sistema de Agendamento de Salas e Laboratórios • IFAC
  </footer>
</body>
</html>
