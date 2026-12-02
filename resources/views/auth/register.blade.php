<x-guest-layout>
  <div class="mb-6 pb-5 border-b border-slate-200 flex items-center gap-3">
    <div class="w-10 h-10 bg-green-800 rounded-lg flex items-center justify-center text-white shrink-0" aria-hidden="true">
      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
    </div>
    <div>
      <h1 class="text-lg font-semibold text-slate-900 leading-tight">SASL — Criar conta</h1>
      <p class="text-xs text-slate-500">Novas contas aguardam liberação do administrador</p>
    </div>
  </div>

  <form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
      <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nome completo</label>
      <input
        id="name"
        class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-800 focus:border-green-800"
        type="text"
        name="name"
        value="{{ old('name') }}"
        required
        autofocus
        autocomplete="name"
        placeholder="Seu nome completo"
        @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
      >
      <x-input-error id="name-error" :messages="$errors->get('name')" class="mt-1.5" />
    </div>

    <div>
      <label for="email" class="block text-sm font-medium text-slate-700 mb-1">E-mail institucional</label>
      <input
        id="email"
        class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-800 focus:border-green-800"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autocomplete="username"
        placeholder="usuario@ifac.edu.br"
        @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
      >
      <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-1.5" />
    </div>

    <div>
      <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Senha</label>
      <div class="relative">
        <input
          id="password"
          class="block w-full pl-3 pr-10 py-2 border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-800 focus:border-green-800"
          type="password"
          name="password"
          required
          autocomplete="new-password"
          placeholder="Mínimo de 8 caracteres"
          @if($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
        >
        <button
          type="button"
          aria-label="Mostrar ou ocultar senha"
          class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 rounded"
          onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';"
        >
          <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
        </button>
      </div>
      <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-1.5" />
    </div>

    <div>
      <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmar senha</label>
      <div class="relative">
        <input
          id="password_confirmation"
          class="block w-full pl-3 pr-10 py-2 border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-800 focus:border-green-800"
          type="password"
          name="password_confirmation"
          required
          autocomplete="new-password"
          placeholder="Repita a senha"
          @if($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif
        >
        <button
          type="button"
          aria-label="Mostrar ou ocultar confirmação de senha"
          class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 rounded"
          onclick="const p = document.getElementById('password_confirmation'); p.type = p.type === 'password' ? 'text' : 'password';"
        >
          <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
        </button>
      </div>
      <x-input-error id="password-confirmation-error" :messages="$errors->get('password_confirmation')" class="mt-1.5" />
    </div>

    <button type="submit" class="w-full py-2.5 px-4 rounded-lg text-sm font-medium text-white bg-green-800 hover:bg-green-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-800">
      Cadastrar
    </button>

    <p class="pt-2 text-center text-sm text-slate-600">
      Já possui conta?
      <a href="{{ route('login') }}" class="font-medium text-green-800 hover:text-green-900 underline underline-offset-2">
        Entrar
      </a>
    </p>
  </form>
</x-guest-layout>
