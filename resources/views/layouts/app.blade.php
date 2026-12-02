<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'SASL — IFAC') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&family=jetbrains-mono:400,500&display=swap" rel="stylesheet" />

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    [x-cloak] { display: none !important; }
    .font-mono { font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace; }
    html.alto-contraste body,
    html.alto-contraste .bg-slate-50,
    html.alto-contraste .bg-slate-100 { background-color: #000 !important; color: #fff !important; }
    html.alto-contraste aside,
    html.alto-contraste header,
    html.alto-contraste main,
    html.alto-contraste footer,
    html.alto-contraste .bg-white,
    html.alto-contraste .bg-gray-50,
    html.alto-contraste .bg-green-50,
    html.alto-contraste .bg-amber-50,
    html.alto-contraste .bg-red-50 { background-color: #0a0a0a !important; color: #fff !important; border-color: #ffd600 !important; }
    html.alto-contraste .text-slate-900,
    html.alto-contraste .text-slate-700,
    html.alto-contraste .text-slate-600,
    html.alto-contraste .text-slate-500,
    html.alto-contraste .text-gray-900,
    html.alto-contraste .text-gray-700,
    html.alto-contraste .text-gray-600,
    html.alto-contraste .text-green-800 { color: #fff !important; }
    html.alto-contraste .bg-green-800,
    html.alto-contraste .bg-green-900 { background-color: #ffd600 !important; color: #000 !important; border-color: #ffd600 !important; }
    html.alto-contraste a,
    html.alto-contraste button { outline-color: #ffd600 !important; }
    html.alto-contraste input,
    html.alto-contraste select,
    html.alto-contraste textarea { background-color: #111 !important; color: #fff !important; border-color: #ffd600 !important; }
  </style>
  <script>
    (function () {
      const fs = localStorage.getItem('sasl_font_scale');
      if (fs) document.documentElement.style.fontSize = fs + '%';
      if (localStorage.getItem('sasl_high_contrast') === '1') {
        document.documentElement.classList.add('alto-contraste');
      }
    })();
  </script>
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900 flex h-screen">
  <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-green-800 focus:text-white focus:rounded-lg focus:font-medium">
    Pular para o conteúdo principal
  </a>

  <!-- Sidebar -->
  <aside class="w-64 shrink-0 bg-white h-full flex flex-col justify-between border-r border-slate-200">
    <div>
      <!-- Logo Area -->
      <div class="h-16 flex items-center px-5 border-b border-slate-200">
        <a href="{{ Auth::user()->isPendente() ? route('conta.pendente') : route('dashboard') }}" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 rounded-md">
          <div class="w-8 h-8 bg-green-800 rounded-md flex items-center justify-center text-white shrink-0" aria-hidden="true">
            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
          </div>
          <div>
            <p class="font-semibold text-sm leading-tight text-slate-900">SASL</p>
            <p class="text-xs text-slate-500 leading-tight">Salas e laboratórios</p>
          </div>
        </a>
      </div>

      <!-- Navigation Links -->
      <nav aria-label="Navegação principal" class="p-3 space-y-1">
        @php
          $navBase = 'flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800';
          $navActive = 'bg-green-50 text-green-900 font-medium border border-green-200';
          $navIdle = 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 border border-transparent';
        @endphp

        @if(Auth::user()->isPendente())
          <a href="{{ route('conta.pendente') }}" class="{{ $navBase }} {{ request()->routeIs('conta.pendente') ? $navActive : $navIdle }}">
            <span class="flex items-center gap-2.5">
              <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              Aguardando liberação
            </span>
          </a>
        @else
          <a href="{{ route('dashboard') }}" class="{{ $navBase }} {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
            <span class="flex items-center gap-2.5">
              <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
              Início
            </span>
          </a>

          @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Usuários
              </span>
              @php $usuariosPendentes = \App\Models\User::where('role', \App\Models\User::ROLE_PENDENTE)->count(); @endphp
              @if($usuariosPendentes > 0)
                <span class="font-mono tabular-nums bg-amber-100 text-amber-800 text-xs font-medium px-2 py-0.5 rounded-md">{{ $usuariosPendentes }}</span>
              @endif
            </a>
          @endif

          @if(Auth::user()->isGestorEspacos())
            <a href="{{ route('salas.index') }}" class="{{ $navBase }} {{ request()->routeIs('salas.*') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Salas
              </span>
            </a>

            <a href="{{ route('laboratorios.index') }}" class="{{ $navBase }} {{ request()->routeIs('laboratorios.*') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Laboratórios
              </span>
            </a>

            <a href="{{ route('manutencoes.index') }}" class="{{ $navBase }} {{ request()->routeIs('manutencoes.index') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Manutenções
              </span>
              @php $chamadosAbertos = \App\Models\Manutencao::whereIn('status', \App\Models\Manutencao::ACTIVE_STATUSES)->count(); @endphp
              @if($chamadosAbertos > 0)
                <span class="font-mono tabular-nums bg-red-100 text-red-800 text-xs font-medium px-2 py-0.5 rounded-md">{{ $chamadosAbertos }}</span>
              @endif
            </a>
          @endif

          @if(Auth::user()->isAluno())
            <a href="{{ route('agendamentos.create') }}" class="{{ $navBase }} {{ request()->routeIs('agendamentos.create') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Agendar
              </span>
            </a>

            <a href="{{ route('agendamentos.index') }}" class="{{ $navBase }} {{ request()->routeIs('agendamentos.index') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Minhas reservas
              </span>
            </a>

            <a href="{{ route('manutencoes.minhas') }}" class="{{ $navBase }} {{ request()->routeIs('manutencoes.minhas') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Meus chamados
              </span>
            </a>
          @endif

          @if(Auth::user()->isAprovador())
            <a href="{{ route('agendamentos.index') }}" class="{{ $navBase }} {{ request()->routeIs('agendamentos.*') ? $navActive : $navIdle }}">
              <span class="flex items-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Solicitações
              </span>
              @php $pendentes = \App\Models\Agendamento::where('status_agendamento', 'pendente')->count(); @endphp
              @if($pendentes > 0)
                <span class="font-mono tabular-nums bg-red-100 text-red-800 text-xs font-medium px-2 py-0.5 rounded-md">{{ $pendentes }}</span>
              @endif
            </a>
          @endif
        @endif
      </nav>
    </div>

    <div class="p-3 border-t border-slate-200">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800">
          <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
          Sair
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col h-full min-w-0">
    <!-- Top Header -->
    <header class="h-16 shrink-0 flex justify-between items-center px-6 sm:px-8 gap-4 border-b border-slate-200 bg-white">
      {{-- Barra de Acessibilidade --}}
      <div
        x-data="{
          scale: Number(localStorage.getItem('sasl_font_scale') || 100),
          contrast: localStorage.getItem('sasl_high_contrast') === '1',
          setScale(val) {
            this.scale = Math.min(130, Math.max(85, val));
            document.documentElement.style.fontSize = this.scale + '%';
            localStorage.setItem('sasl_font_scale', String(this.scale));
          },
          toggleContrast() {
            this.contrast = !this.contrast;
            document.documentElement.classList.toggle('alto-contraste', this.contrast);
            localStorage.setItem('sasl_high_contrast', this.contrast ? '1' : '0');
          }
        }"
        class="flex items-center gap-1.5"
        role="region"
        aria-label="Controles de acessibilidade"
      >
        <button type="button" @click="setScale(scale - 10)" aria-label="Diminuir tamanho da fonte" class="px-2 py-1 text-xs font-mono font-medium rounded border border-slate-300 text-slate-700 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800">A-</button>
        <button type="button" @click="setScale(100)" aria-label="Tamanho padrão da fonte" class="px-2 py-1 text-xs font-mono font-medium rounded border border-slate-300 text-slate-700 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800">A</button>
        <button type="button" @click="setScale(scale + 10)" aria-label="Aumentar tamanho da fonte" class="px-2 py-1 text-xs font-mono font-medium rounded border border-slate-300 text-slate-700 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800">A+</button>
        <button type="button" @click="toggleContrast()" :aria-pressed="contrast.toString()" aria-label="Alternar alto contraste" class="px-2.5 py-1 text-xs font-medium rounded border border-slate-300 text-slate-700 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800">
          Alto contraste
        </button>
      </div>

      <!-- Profile Dropdown -->
      <div x-data="{ open: false }" class="relative">
        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Menu do usuário {{ Auth::user()->name }}" class="flex items-center gap-2.5 text-sm text-slate-700 font-medium hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 rounded-lg px-2 py-1.5">
          <span class="w-7 h-7 bg-slate-200 text-slate-700 rounded-full flex items-center justify-center text-xs font-semibold" aria-hidden="true">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
          </span>
          <span>{{ Auth::user()->name }}</span>
          <svg class="w-4 h-4 text-slate-400" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
        </button>

        <div x-show="open" @click.away="open = false" @keydown.escape.window="open = false" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-lg shadow-md py-1 z-50">
          <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Perfil</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Sair</button>
          </form>
        </div>
      </div>
    </header>

    <!-- Main Workspace -->
    <main id="conteudo-principal" tabindex="-1" class="flex-1 overflow-y-auto p-6 sm:p-8 focus:outline-none">
      <div class="max-w-7xl mx-auto">
        @if(session('success'))
          <div role="status" aria-live="polite" class="mb-6 px-4 py-3 bg-green-50 text-green-900 rounded-lg border border-green-200 text-sm">
            {{ session('success') }}
          </div>
        @endif
        @if(session('error'))
          <div role="alert" aria-live="assertive" class="mb-6 px-4 py-3 bg-red-50 text-red-900 rounded-lg border border-red-200 text-sm">
            {{ session('error') }}
          </div>
        @endif

        {{ $slot }}
      </div>
    </main>

    <footer class="px-8 py-3 border-t border-slate-200 text-center text-xs text-slate-500 bg-white">
      {{ date('Y') }} SASL — Sistema de Agendamento de Salas e Laboratórios • IFAC
    </footer>
  </div>

  {{-- Widget VLibras --}}
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
  </div>
  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script>
    if (window.VLibras) {
      new window.VLibras.Widget('https://vlibras.gov.br/app');
    }
  </script>
</body>
</html>
