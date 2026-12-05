<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'pop/rock', 'punk',      'industrial', 'hardrock', 'new wave', 'dance',
            'reggae',   'jazz',      'dubstep',    'blues',    'indie rock', 'noise',
            'electro',  'techno',    'folk',       'hip hop',  'soul',
        ];

        foreach ($genres as $genreName) {
            Genre::updateOrCreate(
                ['name' => $genreName], // find by name
                ['name' => $genreName]  // data to save
            );
        }
    }
}
