<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index()
    {
        $players = Player::with('team')->latest()->get();

        return view('players.index', compact('players'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();

        return view('players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'number' => 'nullable|integer|min:0',
            'position' => 'nullable|max:255',
            'age' => 'nullable|integer|min:1',
        ]);

        Player::create($request->only([
            'team_id',
            'first_name',
            'last_name',
            'number',
            'position',
            'age',
        ]));

        return redirect()
            ->route('players.index')
            ->with('success', 'Jugador registrado correctamente.');
    }

    public function show(Player $player)
    {
        $player->load('team');

        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        $teams = Team::orderBy('name')->get();

        return view('players.edit', compact('player', 'teams'));
    }

    public function update(Request $request, Player $player)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'number' => 'nullable|integer|min:0',
            'position' => 'nullable|max:255',
            'age' => 'nullable|integer|min:1',
        ]);

        $player->update($request->only([
            'team_id',
            'first_name',
            'last_name',
            'number',
            'position',
            'age',
        ]));

        return redirect()
            ->route('players.index')
            ->with('success', 'Jugador actualizado correctamente.');
    }

    public function destroy(Player $player)
    {
        $player->delete();

        return redirect()
            ->route('players.index')
            ->with('success', 'Jugador eliminado correctamente.');
    }
}