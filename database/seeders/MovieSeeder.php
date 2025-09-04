<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            ['title' => 'Inception', 'status' => 'published'],
            ['title' => 'Interstellar', 'status' => 'draft'],
            ['title' => 'The Matrix', 'status' => 'published'],
            ['title' => 'Joker', 'status' => 'draft'],
        ];

        foreach ($movies as $m) {
            /** @var Movie $movie */
            $movie = Movie::firstOrCreate(['title' => $m['title']], [
                'status' => $m['status'],
                'poster_path' => null,
            ]);

            $genreIds = Genre::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $movie->genres()->syncWithoutDetaching($genreIds);
        }
    }
}
