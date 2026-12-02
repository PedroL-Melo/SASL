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
  </head>
  <body class="font-sans text-slate-900 antialiased bg-slate-50">
    <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-green-800 focus:text-white focus:rounded-lg focus:font-medium">
      Pular para o conteúdo principal
    </a>

    <div class="min-h-screen flex flex-col justify-between items-center px-4 py-8">
      <div class="w-full max-w-md my-auto">
        <main id="conteudo-principal" tabindex="-1" class="w-full p-6 sm:p-8 bg-white border border-slate-200 rounded-xl shadow-sm focus:outline-none">
          {{ $slot }}
        </main>
      </div>

      <footer class="mt-8 w-full text-center text-xs text-slate-500">
        {{ date('Y') }} SASL — Sistema de Agendamento de Salas e Laboratórios • IFAC
      </footer>
    </div>
  </body>
</html>
