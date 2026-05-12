<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Jugadores
            </h2>

            <a href="{{ route('players.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Nuevo jugador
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
                            <th class="text-left p-2">Equipo</th>
                            <th class="text-left p-2">Número</th>
                            <th class="text-left p-2">Posición</th>
                            <th class="text-left p-2">Edad</th>
                            <th class="text-left p-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($players as $player)
                            <tr class="border-b">
                                <td class="p-2">
                                    {{ $player->first_name }} {{ $player->last_name }}
                                </td>
                                <td class="p-2">
                                    {{ $player->team->name ?? 'Sin equipo' }}
                                </td>
                                <td class="p-2">
                                    {{ $player->number ?? '-' }}
                                </td>
                                <td class="p-2">
                                    {{ $player->position ?? '-' }}
                                </td>
                                <td class="p-2">
                                    {{ $player->age ?? '-' }}
                                </td>
                                <td class="p-2 flex gap-2">
                                    <a href="{{ route('players.show', $player) }}"
                                       class="text-blue-600 hover:underline">
                                        Ver
                                    </a>

                                    <a href="{{ route('players.edit', $player) }}"
                                       class="text-yellow-600 hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('players.destroy', $player) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este jugador?')">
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
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    No hay jugadores registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>