<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;
use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $teamsCount = Team::count();
    $playersCount = Player::count();
    $gamesCount = Game::count();
    $playedGamesCount = Game::where('status', 'jugado')->count();

    return view('dashboard', compact(
        'teamsCount',
        'playersCount',
        'gamesCount',
        'playedGamesCount'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('teams', TeamController::class)
    ->middleware(['auth']);

Route::resource('players', PlayerController::class)
    ->middleware(['auth']);

Route::resource('games', GameController::class)
    ->middleware(['auth']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';