<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Release;
use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(int $trackCount = 15): void
    {
        $genreNames = [
            'FunkChill',
            'CyberChill',
            'ChillHop',
            'DeepWork',
            'Lo-Fi Beats',
            'Ambient',
        ];

        $genres = collect($genreNames)->map(function (string $name) {
            return Genre::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        });

        for ($i = 1; $i <= $trackCount; $i++) {
            /** @var Genre $genre */
            $genre = $genres->random();

            $release = Release::factory()
                ->for($genre)
                ->create([
                    'type' => 'single',
                ]);

            Track::factory()
                ->for($release)
                ->create([
                    'title' => $release->title,
                    'sort_order' => 1,
                ]);
        }
    }
}