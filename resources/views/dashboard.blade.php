<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel principal - Liga de Básquetbol
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-gray-500 text-sm font-medium">Equipos</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $teamsCount }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-gray-500 text-sm font-medium">Jugadores</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $playersCount }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-gray-500 text-sm font-medium">Partidos</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $gamesCount }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-gray-500 text-sm font-medium">Partidos jugados</h3>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $playedGamesCount }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">
                    Bienvenido al sistema
                </h3>

                <p class="text-gray-700 mb-6">
                    Desde este panel puedes administrar los equipos, jugadores y partidos de la liga de básquetbol.
                    También puedes registrar resultados y consultar la información principal del torneo.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('teams.index') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Gestionar equipos
                    </a>

                    <a href="{{ route('players.index') }}"
                       class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Gestionar jugadores
                    </a>

                    <a href="{{ route('games.index') }}"
                       class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                        Gestionar partidos
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
