<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle del jugador
            </h2>

            <a href="{{ route('players.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">
                    {{ $player->first_name }} {{ $player->last_name }}
                </h3>

                <p class="mb-2">
                    <strong>Equipo:</strong> {{ $player->team->name ?? 'Sin equipo' }}
                </p>

                <p class="mb-2">
                    <strong>Número:</strong> {{ $player->number ?? '-' }}
                </p>

                <p class="mb-2">
                    <strong>Posición:</strong> {{ $player->position ?? '-' }}
                </p>

                <p class="mb-4">
                    <strong>Edad:</strong> {{ $player->age ?? '-' }}
                </p>

                <a href="{{ route('players.edit', $player) }}"
                   class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                    Editar jugador
                </a>
            </div>
        </div>
    </div>
</x-app-layout>