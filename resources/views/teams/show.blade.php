<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle del equipo
            </h2>

            <a href="{{ route('teams.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-2xl font-bold mb-4">
                    {{ $team->name }}
                </h3>

                <p class="mb-2">
                    <strong>Ciudad:</strong> {{ $team->city ?? 'Sin ciudad' }}
                </p>

                <p class="mb-2">
                    <strong>Entrenador:</strong> {{ $team->coach ?? 'Sin entrenador' }}
                </p>

                <p class="mb-4">
                    <strong>Descripción:</strong>
                    {{ $team->description ?? 'Sin descripción' }}
                </p>

                <a href="{{ route('teams.edit', $team) }}"
                   class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                    Editar equipo
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">
                    Jugadores del equipo
                </h3>

                @if ($team->players->count() > 0)
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left p-2">Nombre</th>
                                <th class="text-left p-2">Número</th>
                                <th class="text-left p-2">Posición</th>
                                <th class="text-left p-2">Edad</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($team->players as $player)
                                <tr class="border-b">
                                    <td class="p-2">
                                        {{ $player->first_name }} {{ $player->last_name }}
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500">
                        Este equipo todavía no tiene jugadores registrados.
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>