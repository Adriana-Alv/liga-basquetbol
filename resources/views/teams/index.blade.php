<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Equipos
            </h2>

            <a href="{{ route('teams.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Nuevo equipo
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left p-2">Nombre</th>
                            <th class="text-left p-2">Ciudad</th>
                            <th class="text-left p-2">Entrenador</th>
                            <th class="text-left p-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($teams as $team)
                            <tr class="border-b">
                                <td class="p-2">{{ $team->name }}</td>
                                <td class="p-2">{{ $team->city ?? 'Sin ciudad' }}</td>
                                <td class="p-2">{{ $team->coach ?? 'Sin entrenador' }}</td>
                                <td class="p-2 flex gap-2">
                                    <a href="{{ route('teams.show', $team) }}"
                                       class="text-blue-600 hover:underline">
                                        Ver
                                    </a>

                                    <a href="{{ route('teams.edit', $team) }}"
                                       class="text-yellow-600 hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('teams.destroy', $team) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este equipo?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500">
                                    No hay equipos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>