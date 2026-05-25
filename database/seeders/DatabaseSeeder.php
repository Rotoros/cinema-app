<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movie;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Movie::create([
            'title' => 'Interstellar',
            'genre' => 'Sci-Fi'
        ]);

        Movie::create([
            'title' => 'Gladiator',
            'genre' => 'Action'
        ]);

        Movie::create([
            'title' => 'Coco',
            'genre' => 'Animation'
        ]);
    }
}
