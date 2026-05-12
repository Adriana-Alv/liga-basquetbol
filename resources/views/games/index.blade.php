<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Partidos
            </h2>

            <a href="{{ route('games.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Nuevo partido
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

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left p-2">Fecha</th>
                            <th class="text-left p-2">Partido</th>
                            <th class="text-left p-2">Marcador</th>
                            <th class="text-left p-2">Estado</th>
                            <th class="text-left p-2">Lugar</th>
                            <th class="text-left p-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($games as $game)
                            <tr class="border-b">
                                <td class="p-2">
                                    {{ $game->game_date }} {{ $game->game_time }}
                                </td>

                                <td class="p-2">
                                    {{ $game->homeTeam->name ?? 'Local' }}
                                    vs
                                    {{ $game->awayTeam->name ?? 'Visitante' }}
                                </td>

                                <td class="p-2">
                                    @if ($game->status === 'jugado')
                                        {{ $game->home_score }} - {{ $game->away_score }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="p-2">
                                    {{ ucfirst($game->status) }}
                                </td>

                                <td class="p-2">
                                    {{ $game->location ?? '-' }}
                                </td>

                                <td class="p-2 flex gap-2">
                                    <a href="{{ route('games.show', $game) }}"
                                       class="text-blue-600 hover:underline">
                                        Ver
                                    </a>

                                    <a href="{{ route('games.edit', $game) }}"
                                       class="text-yellow-600 hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('games.destroy', $game) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este partido?')">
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
                                    No hay partidos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>