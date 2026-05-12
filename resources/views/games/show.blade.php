<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle del partido
            </h2>

            <a href="{{ route('games.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">
                    {{ $game->homeTeam->name ?? 'Equipo local' }}
                    vs
                    {{ $game->awayTeam->name ?? 'Equipo visitante' }}
                </h3>

                <p class="mb-2">
                    <strong>Fecha:</strong> {{ $game->game_date }}
                </p>

                <p class="mb-2">
                    <strong>Hora:</strong> {{ $game->game_time ?? '-' }}
                </p>

                <p class="mb-2">
                    <strong>Lugar:</strong> {{ $game->location ?? '-' }}
                </p>

                <p class="mb-2">
                    <strong>Estado:</strong> {{ ucfirst($game->status) }}
                </p>

                <p class="mb-4">
                    <strong>Marcador:</strong>
                    @if ($game->status === 'jugado')
                        {{ $game->home_score }} - {{ $game->away_score }}
                    @else
                        Partido pendiente
                    @endif
                </p>

                <a href="{{ route('games.edit', $game) }}"
                   class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                    Editar partido
                </a>
            </div>
        </div>
    </div>
</x-app-layout>