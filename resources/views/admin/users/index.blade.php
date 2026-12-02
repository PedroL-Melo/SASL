<x-app-layout>
  <div class="mb-6">
    <h1 class="text-2xl font-semibold text-slate-900">Gestão de usuários</h1>
    <p class="text-sm text-slate-600 mt-0.5">Defina o cargo de cada conta cadastrada no sistema</p>
  </div>

  @php
    $roleLabels = [
      'pendente' => 'Pendente',
      'aluno' => 'Aluno',
      'gestor_espacos' => 'Gestor de espaços',
      'aprovador' => 'Aprovador',
      'admin' => 'Admin principal',
    ];
  @endphp

  <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs">
          <th class="px-4 py-3 font-medium">Nome</th>
          <th class="px-4 py-3 font-medium">E-mail</th>
          <th class="px-4 py-3 font-medium">Cargo atual</th>
          <th class="px-4 py-3 font-medium text-right">Alterar cargo</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($users as $user)
          <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3.5 text-slate-900 font-medium">{{ $user->name }}</td>
            <td class="px-4 py-3.5 text-slate-600 font-mono text-xs">{{ $user->email }}</td>
            <td class="px-4 py-3.5">
              @if($user->role === 'pendente')
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-amber-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>Pendente</span>
              @elseif($user->role === 'admin')
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-slate-300 bg-slate-100 text-slate-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-slate-700" aria-hidden="true"></span>Admin principal</span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-green-800 text-xs font-medium"><span class="w-1.5 h-1.5 rounded-full bg-green-700" aria-hidden="true"></span>{{ $roleLabels[$user->role] ?? $user->role }}</span>
              @endif
            </td>
            <td class="px-4 py-3.5 text-right">
              <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="inline-flex items-center gap-2">
                @csrf
                @method('PATCH')
                <label for="role-{{ $user->id }}" class="sr-only">Cargo de {{ $user->name }}</label>
                <select id="role-{{ $user->id }}" name="role" class="rounded-lg border-slate-300 text-xs text-slate-800 focus:border-green-800 focus:ring-green-800">
                  @foreach($roles as $role)
                    <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>
                      {{ $roleLabels[$role] ?? $role }}
                    </option>
                  @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 bg-green-800 hover:bg-green-900 text-white text-xs font-medium rounded-lg transition-colors">
                  Salvar
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="p-8 text-center text-slate-500">Nenhum usuário encontrado.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
