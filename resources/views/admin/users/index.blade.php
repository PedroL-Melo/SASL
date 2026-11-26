<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Gestão de Usuários</h2>
            <p class="text-sm text-gray-500 mt-1">Defina os cargos dos usuários cadastrados no sistema.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @php
        $roleLabels = [
            'pendente' => 'Pendente',
            'aluno' => 'Aluno',
            'gestor_espacos' => 'Gestor de Espaços',
            'aprovador' => 'Aprovador',
            'admin' => 'Admin Principal',
        ];
    @endphp

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600">
                    <th class="p-4 font-semibold">Nome</th>
                    <th class="p-4 font-semibold">E-mail</th>
                    <th class="p-4 font-semibold">Cargo Atual</th>
                    <th class="p-4 font-semibold text-right">Alterar Cargo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="p-4 text-gray-800 font-medium">{{ $user->name }}</td>
                        <td class="p-4 text-gray-600">{{ $user->email }}</td>
                        <td class="p-4">
                            @if($user->role === 'pendente')
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold uppercase">Pendente</span>
                            @elseif($user->role === 'admin')
                                <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold uppercase">Admin Principal</span>
                            @elseif($user->role === 'gestor_espacos')
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold uppercase">Gestor de Espaços</span>
                            @elseif($user->role === 'aprovador')
                                <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold uppercase">Aprovador</span>
                            @else
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase">Aluno</span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="rounded-lg border-gray-300 text-sm focus:border-[#76A068] focus:ring-[#76A068]">
                                    @foreach($roles as $role)
                                        <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>
                                            {{ $roleLabels[$role] ?? $role }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-1.5 bg-[#76A068] hover:bg-[#608754] text-white text-sm font-semibold rounded-lg transition-colors">
                                    Salvar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">Nenhum usuário encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
