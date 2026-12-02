<x-app-layout>
  <div class="max-w-lg mx-auto mt-10 bg-white rounded-xl border border-slate-200 p-8">
    <div class="flex items-center gap-3 mb-4">
      <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 shrink-0" aria-hidden="true">
        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
      </div>
      <div>
        <h1 class="text-lg font-semibold text-slate-900">Conta Aguardando Liberação</h1>
        <p class="text-xs text-slate-500">Perfil atual: <span class="font-mono text-amber-700">pendente</span></p>
      </div>
    </div>

    <p class="text-sm text-slate-600 leading-relaxed mb-6">
      O cadastro de <strong class="text-slate-900">{{ Auth::user()->name }}</strong> foi registrado, mas o acesso ao painel depende da definição de cargo pelo Admin Principal.
    </p>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-slate-900">
        Sair da conta
      </button>
    </form>
  </div>
</x-app-layout>
