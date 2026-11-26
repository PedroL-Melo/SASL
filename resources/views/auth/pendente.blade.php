<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
        <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-yellow-100 mb-4">
            <svg class="h-7 w-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Conta Aguardando Liberação</h1>

        <p class="text-gray-600 text-sm mb-6">
            Olá, <span class="font-semibold">{{ Auth::user()->name }}</span>! Seu cadastro foi realizado com sucesso,
            mas sua conta ainda está com o cargo <span class="font-semibold text-yellow-700">Pendente</span>.
            Aguarde o <strong>Admin Principal</strong> definir o seu cargo para liberar o acesso ao sistema.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold rounded-lg transition-colors">
                Sair da conta
            </button>
        </form>
    </div>
</x-app-layout>
