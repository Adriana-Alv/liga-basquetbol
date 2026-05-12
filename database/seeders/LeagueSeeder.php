<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Seeder;

class LeagueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $team1 = Team::create([
            'name' => 'Tigres Basket',
            'city' => 'Lima',
            'coach' => 'Carlos Mendoza',
            'description' => 'Equipo con estilo ofensivo y jugadores jóvenes.',
        ]);

        $team2 = Team::create([
            'name' => 'Cóndores BC',
            'city' => 'Arequipa',
            'coach' => 'Luis Ramírez',
            'description' => 'Equipo fuerte en defensa y juego colectivo.',
        ]);

        $team3 = Team::create([
            'name' => 'Titanes del Norte',
            'city' => 'Trujillo',
            'coach' => 'Miguel Torres',
            'description' => 'Equipo competitivo con experiencia en torneos locales.',
        ]);

        Player::create([
            'team_id' => $team1->id,
            'first_name' => 'Andrés',
            'last_name' => 'Vargas',
            'number' => 7,
            'position' => 'Base',
            'age' => 22,
        ]);

        Player::create([
            'team_id' => $team1->id,
            'first_name' => 'Mario',
            'last_name' => 'Salazar',
            'number' => 12,
            'position' => 'Escolta',
            'age' => 24,
        ]);

        Player::create([
            'team_id' => $team2->id,
            'first_name' => 'Diego',
            'last_name' => 'Flores',
            'number' => 10,
            'position' => 'Alero',
            'age' => 21,
        ]);

        Player::create([
            'team_id' => $team2->id,
            'first_name' => 'Renato',
            'last_name' => 'Castillo',
            'number' => 15,
            'position' => 'Pívot',
            'age' => 25,
        ]);

        Player::create([
            'team_id' => $team3->id,
            'first_name' => 'Joaquín',
            'last_name' => 'Paredes',
            'number' => 5,
            'position' => 'Base',
            'age' => 23,
        ]);

        Player::create([
            'team_id' => $team3->id,
            'first_name' => 'Hugo',
            'last_name' => 'Medina',
            'number' => 20,
            'position' => 'Ala-pívot',
            'age' => 26,
        ]);

        Game::create([
            'home_team_id' => $team1->id,
            'away_team_id' => $team2->id,
            'game_date' => '2026-05-20',
            'game_time' => '18:00',
            'location' => 'Coliseo Municipal',
            'home_score' => 78,
            'away_score' => 72,
            'status' => 'jugado',
        ]);

        Game::create([
            'home_team_id' => $team2->id,
            'away_team_id' => $team3->id,
            'game_date' => '2026-05-25',
            'game_time' => '19:30',
            'location' => 'Polideportivo Central',
            'home_score' => null,
            'away_score' => null,
            'status' => 'programado',
        ]);

        Game::create([
            'home_team_id' => $team3->id,
            'away_team_id' => $team1->id,
            'game_date' => '2026-05-30',
            'game_time' => '20:00',
            'location' => 'Cancha Norte',
            'home_score' => null,
            'away_score' => null,
            'status' => 'programado',
        ]);
    }
}
