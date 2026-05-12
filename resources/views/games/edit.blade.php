<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar partido
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('games.update', $game) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Equipo local</label>
                        <select name="home_team_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}" @selected(old('home_team_id', $game->home_team_id) == $team->id)>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Equipo visitante</label>
                        <select name="away_team_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($teams as $team)
                                <option value="{{ $team->id }}" @selected(old('away_team_id', $game->away_team_id) == $team->id)>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Fecha</label>
                        <input type="date" name="game_date" value="{{ old('game_date', $game->game_date) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Hora</label>
                        <input type="time" name="game_time" value="{{ old('game_time', $game->game_time) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Lugar</label>
                        <input type="text" name="location" value="{{ old('location', $game->location) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Puntos local</label>
                        <input type="number" name="home_score" value="{{ old('home_score', $game->home_score) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Puntos visitante</label>
                        <input type="number" name="away_score" value="{{ old('away_score', $game->away_score) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Estado</label>
                        <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="programado" @selected(old('status', $game->status) == 'programado')>Programado</option>
                            <option value="jugado" @selected(old('status', $game->status) == 'jugado')>Jugado</option>
                            <option value="cancelado" @selected(old('status', $game->status) == 'cancelado')>Cancelado</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Actualizar
                        </button>

                        <a href="{{ route('games.index') }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>