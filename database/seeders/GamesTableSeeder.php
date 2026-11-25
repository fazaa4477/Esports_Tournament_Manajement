<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GamesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'name' => 'Mobile Legends: Bang Bang',
                'slug' => 'mobile-legends-bang-bang',
                'scoring_type' => Game::SCORING_BRACKET,
                'win_placement_points' => null,
                'team_size' => 5,
                'icon_path' => null,
            ],
            [
                'name' => 'Valorant',
                'slug' => 'valorant',
                'scoring_type' => Game::SCORING_BRACKET,
                'win_placement_points' => null,
                'team_size' => 5,
                'icon_path' => null,
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'scoring_type' => Game::SCORING_POINTS,
                'win_placement_points' => 12,
                'team_size' => 4,
                'icon_path' => null,
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'scoring_type' => Game::SCORING_POINTS,
                'win_placement_points' => 10,
                'team_size' => 4,
                'icon_path' => null,
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(['slug' => $game['slug']], $game);
        }
    }
}
