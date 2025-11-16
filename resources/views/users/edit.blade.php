<x-app-layout>
    @if (session('success'))
        <x-alert type="green" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="red" :message="session('error')" />
    @endif

    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-2xl font-semibold mb-6">Editar Usuário</h1>

        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Nome</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded border-gray-300" required>
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded border-gray-300" required>
            </div>

            <div>
                <label class="block mb-1">Tipo de usuário</label>
                <select name="role" class="w-full rounded border-gray-300" required>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" @selected($user->role === $role)>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1">Senha (opcional)</label>
                <input type="password" name="password" class="w-full rounded border-gray-300">
                <p class="text-sm text-gray-500 mt-1">Preencha apenas se deseja redefinir.</p>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <a href="{{ route('users.index') }}" class="px-4 py-2 rounded bg-gray-300">Cancelar</a>
                <button class="px-4 py-2 rounded bg-blue-600 text-white">Salvar</button>
            </div>
        </form>
    </div>
</x-app-layout>
