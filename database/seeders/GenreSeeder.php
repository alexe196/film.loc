<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Action', 'Drama', 'Comedy', 'Fantasy', 'Sci-Fi', 'Thriller'];
        foreach ($names as $name) {
            Genre::firstOrCreate(['name' => $name]);
        }
    }
}
