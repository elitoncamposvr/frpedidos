<x-app-layout>
    @if (session('success'))
        <x-alert type="green" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="red" :message="session('error')" />
    @endif

    <div class="max-w-6xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Usuários</h1>
            <a href="{{ route('users.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white">Novo Usuário</a>
        </div>

        <form method="GET" action="{{ route('users.index') }}" class="mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar..." class="w-64 rounded border-gray-300" />
            <button class="px-3 py-2 rounded bg-gray-700 text-white ml-2">Buscar</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Nome</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Tipo</th>
                    <th class="px-4 py-2 text-left w-32">Ações</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2 capitalize">{{ $user->role }}</td>
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('users.edit', $user) }}" class="px-3 py-1 bg-blue-500 text-white rounded">Editar</a>

                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Deseja realmente excluir?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 bg-red-600 text-white rounded">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if(!$users->count())
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                            Nenhum usuário encontrado.
                        </td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
