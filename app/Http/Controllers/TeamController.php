<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::latest()->get();

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'city' => 'nullable|max:255',
            'coach' => 'nullable|max:255',
            'description' => 'nullable',
        ]);

        Team::create($request->only([
            'name',
            'city',
            'coach',
            'description',
        ]));

        return redirect()
            ->route('teams.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function show(Team $team)
    {
        $team->load('players');

        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|max:255',
            'city' => 'nullable|max:255',
            'coach' => 'nullable|max:255',
            'description' => 'nullable',
        ]);

        $team->update($request->only([
            'name',
            'city',
            'coach',
            'description',
        ]));

        return redirect()
            ->route('teams.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()
            ->route('teams.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}