<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'SASL') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <!-- AlpineJS for Dropdowns etc -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    html.alto-contraste body { background-color: #000 !important; color: #fff !important; }
    html.alto-contraste aside,
    html.alto-contraste header,
    html.alto-contraste main,
    html.alto-contraste footer,
    html.alto-contraste .bg-white,
    html.alto-contraste .bg-gray-50 { background-color: #0a0a0a !important; color: #fff !important; border-color: #ffd600 !important; }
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
<body class="font-sans antialiased bg-[#FAF8F5] text-gray-900 flex h-screen">
  <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-green-800 focus:text-white focus:rounded-lg focus:font-semibold">
    Pular para o conteúdo principal
  </a>

  <!-- Sidebar -->
  <aside class="w-64 bg-[#EBEBEB] h-full flex flex-col justify-between border-r border-gray-300">
    <div>
      <!-- Logo Area -->
      <div class="h-20 flex items-center px-6">
        <div class="flex items-center gap-3">
          <div class="bg-green-700 rounded p-1 text-white" aria-hidden="true">
            <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
          </div>
          <div>
            <p class="font-bold text-lg leading-tight text-gray-900">Agendamento</p>
            <p class="text-xs text-gray-700">Salas e laboratórios</p>
          </div>
        </div>
      </div>

      <!-- Navigation Links -->
      <nav aria-label="Navegação principal" class="mt-4 px-4 space-y-2">
        @if(Auth::user()->isPendente())
          <a href="{{ route('conta.pendente') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('conta.pendente') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Aguardando Liberação
          </a>
        @else
          <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Início
          </a>

          @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Usuários
              </div>
              @php $usuariosPendentes = \App\Models\User::where('role', \App\Models\User::ROLE_PENDENTE)->count(); @endphp
              @if($usuariosPendentes > 0)
                <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $usuariosPendentes }}</span>
              @endif
            </a>
          @endif

          @if(Auth::user()->isGestorEspacos())
            <a href="{{ route('salas.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('salas.*') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
              Salas
            </a>

            <a href="{{ route('laboratorios.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('laboratorios.*') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
              Laboratórios
            </a>

            <a href="{{ route('manutencoes.index') }}" class="flex items-center justify-between px-4 py-3 rounded-lg {{ request()->routeIs('manutencoes.index') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Manutenções
              </div>
              @php $chamadosAbertos = \App\Models\Manutencao::whereIn('status', \App\Models\Manutencao::ACTIVE_STATUSES)->count(); @endphp
              @if($chamadosAbertos > 0)
                <span class="bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $chamadosAbertos }}</span>
              @endif
            </a>
          @endif

          @if(Auth::user()->isAluno())
            <a href="{{ route('agendamentos.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('agendamentos.create') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
              Agendar
            </a>

            <a href="{{ route('agendamentos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('agendamentos.index') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
              Minhas reservas
            </a>

            <a href="{{ route('manutencoes.minhas') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('manutencoes.minhas') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
              Meus chamados
            </a>
          @endif

          @if(Auth::user()->isAprovador())
            <a href="{{ route('agendamentos.index') }}" class="flex items-center justify-between px-4 py-3 rounded-lg {{ request()->routeIs('agendamentos.*') ? 'bg-[#76A068] text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-200' }}">
              <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Solicitações
              </div>
              @php $pendentes = \App\Models\Agendamento::where('status_agendamento', 'pendente')->count(); @endphp
              @if($pendentes > 0)
                <span class="bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendentes }}</span>
              @endif
            </a>
          @endif
        @endif
      </nav>
    </div>

    <div class="p-4 space-y-2 mb-4">
      <a href="#" class="flex items-center gap-3 px-4 py-2 text-gray-700 hover:text-gray-900">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Ajuda
      </a>
      
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-gray-700 hover:text-gray-900 text-left">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
          Sair
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col h-full">
    
    <!-- Top Header -->
    <header class="h-20 flex justify-between items-center px-6 sm:px-10 gap-4 border-b border-gray-200 bg-white">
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
        <button type="button" @click="setScale(scale - 10)" aria-label="Diminuir tamanho da fonte" class="px-2 py-1 text-xs font-bold rounded border border-gray-300 text-gray-700 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f]">A-</button>
        <button type="button" @click="setScale(100)" aria-label="Tamanho padrão da fonte" class="px-2 py-1 text-xs font-bold rounded border border-gray-300 text-gray-700 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f]">A</button>
        <button type="button" @click="setScale(scale + 10)" aria-label="Aumentar tamanho da fonte" class="px-2 py-1 text-xs font-bold rounded border border-gray-300 text-gray-700 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f]">A+</button>
        <button type="button" @click="toggleContrast()" :aria-pressed="contrast.toString()" aria-label="Alternar alto contraste" class="px-2.5 py-1 text-xs font-semibold rounded border border-gray-300 text-gray-800 hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f]">
          Alto Contraste
        </button>
      </div>

      <div class="flex items-center gap-5">
      <button type="button" aria-label="Notificações" class="text-gray-700 hover:text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f] rounded">
        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
      </button>

      <!-- Profile Dropdown -->
      <div x-data="{ open: false }" class="relative">
        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Menu do usuário {{ Auth::user()->name }}" class="flex items-center gap-2 text-gray-800 font-medium hover:text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f] rounded">
          <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden" aria-hidden="true">
            <svg class="w-5 h-5 text-gray-700" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
          </div>
          <span>{{ Auth::user()->name }}</span>
        </button>

        <div x-show="open" @click.away="open = false" @keydown.escape.window="open = false" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1 z-50">
          <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Perfil</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sair</button>
          </form>
        </div>
      </div>

      <a href="{{ route('profile.edit') }}" aria-label="Configurações do perfil" class="text-gray-700 hover:text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#496b3f] rounded">
        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
      </a>
      </div>
    </header>

    <!-- Main Workspace -->
    <main id="conteudo-principal" tabindex="-1" class="flex-1 overflow-y-auto p-10 focus:outline-none">
      @if(session('success'))
        <div role="status" aria-live="polite" class="mb-6 p-4 bg-green-100 text-green-900 rounded-lg shadow border border-green-300">
          {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div role="alert" aria-live="assertive" class="mb-6 p-4 bg-red-100 text-red-900 rounded-lg shadow border border-red-300">
          {{ session('error') }}
        </div>
      @endif

      {{ $slot }}
    </main>

    <footer class="px-10 py-3 border-t border-gray-200 text-center text-xs text-gray-600 bg-white">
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
