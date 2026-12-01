<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SASL') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="font-sans text-gray-900 antialiased bg-white">
    <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-green-800 focus:text-white focus:rounded-lg focus:font-semibold">
      Pular para o conteúdo principal
    </a>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative pb-16">
      <main id="conteudo-principal" tabindex="-1" class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white focus:outline-none">
        {{ $slot }}
      </main>
      
      <footer class="absolute bottom-4 w-full text-center text-xs text-gray-600">
        2026 Sistema de Agendamento. Todos os direitos reservados.
      </footer>
    </div>
  </body>
</html>
