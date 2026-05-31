<?php


namespace database\seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['title' => 'Inception', 'director' => 'Christopher Nolan', 'release_year' => 2010, 'rating' => 8.8],
            ['title' => 'The Dark Knight', 'director' => 'Christopher Nolan', 'release_year' => 2008, 'rating' => 9.0],
            ['title' => 'Interstellar', 'director' => 'Christopher Nolan', 'release_year' => 2014, 'rating' => 8.6],
            ['title' => 'Pulp Fiction', 'director' => 'Quentin Tarantino', 'release_year' => 1994, 'rating' => 8.9],
            ['title' => 'The Matrix', 'director' => 'Lana Wachowski', 'release_year' => 1999, 'rating' => 8.7],
            ['title' => 'Parasite', 'director' => 'Bong Joon Ho', 'release_year' => 2019, 'rating' => 8.5],
        ];

        foreach ($samples as $movie) {
            Movie::create($movie);
        }
    }
}