<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $movies = [
            [
                'title' => 'Avengers: Endgame',
                'description' => 'The Avengers assemble one final time to reverse Thanos\' actions and restore balance to the universe.',
                'poster' => 'posters/avengers-endgame.jpg',
                'genre' => 'Action, Adventure, Drama',
                'trailer' => 'https://www.youtube.com/watch?v=TcMBFSGVi1c',
                'year' => 2019,
                'rating' => 8.4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Spider-Man: No Way Home',
                'description' => 'With Spider-Man\'s identity now revealed, Peter asks Doctor Strange for help to restore his secret.',
                'poster' => 'posters/spider-man-no-way-home.jpg',
                'genre' => 'Action, Adventure, Fantasy',
                'trailer' => 'https://www.youtube.com/watch?v=JfVOs4VSpmA',
                'year' => 2021,
                'rating' => 8.2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Dark Knight',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests.',
                'poster' => 'posters/dark-knight.jpg',
                'genre' => 'Action, Crime, Drama',
                'trailer' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'year' => 2008,
                'rating' => 9.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Inception',
                'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea.',
                'poster' => 'posters/inception.jpg',
                'genre' => 'Action, Sci-Fi, Thriller',
                'trailer' => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'year' => 2010,
                'rating' => 8.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Interstellar',
                'description' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
                'poster' => 'posters/interstellar.jpg',
                'genre' => 'Adventure, Drama, Sci-Fi',
                'trailer' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'year' => 2014,
                'rating' => 8.6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}