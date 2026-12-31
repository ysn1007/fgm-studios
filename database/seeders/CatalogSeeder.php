<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Release;
use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $genreNames = [
            'Ambient'    => 'Ambient',
            'chillfunk'  => 'ChillFunk',
            'chillhop'   => 'ChillHop',
            'cyberchill' => 'CyberChill',
            'cyberpunk'  => 'CyberPunk',
            'deepwork'   => 'DeepWork',
            'lofi'       => 'LoFi',
        ];

        $previewFilesBySlug = [
            'ambient'    => ['track-1.mp3', 'track-2.mp3', 'track-3.mp3', 'track-4.mp3'],
            'chillfunk'  => ['track-1.mp3'],
            'chillhop'   => ['track-1.mp3', 'track-2.mp3', 'track-3.mp3'],
            'cyberchill' => [
                'track-1.mp3', 'track-2.mp3', 'track-3.mp3', 'track-4.mp3',
                'track-5.mp3', 'track-6.mp3', 'track-7.mp3',
            ],
            'cyberpunk'  => ['track-1.mp3', 'track-2.mp3'],
            'deepwork'   => ['track-1.mp3', 'track-2.mp3', 'track-3.mp3'],
            'lofi'       => ['track-1.mp3', 'track-2.mp3'],
        ];

        foreach ($previewFilesBySlug as $slug => $files) {
            if ($files === []) {
                continue;
            }

            $name = $genreNames[$slug] ?? Str::headline($slug);

            $genre = Genre::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );

            foreach ($files as $index => $file) {
                $baseName = pathinfo($file, PATHINFO_FILENAME);
                $title = Str::title(fake()->words(fake()->numberBetween(2, 3), asText: true));
                $releaseSlug = "{$slug}-{$baseName}";

                $release = Release::firstOrCreate(
                    ['slug' => $releaseSlug],
                    [
                        'genre_id' => $genre->id,
                        'title' => $title,
                        'artist' => fake()->userName(),
                        'cover_path' => "covers/{$slug}.jpg",
                        'release_date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
                        'published_at' => now()->subDays(fake()->numberBetween(1, 365)),
                        'type' => 'single',
                    ]
                );

                Track::updateOrCreate(
                    ['release_id' => $release->id, 'sort_order' => 1],
                    [
                        'title' => $title,
                        'duration_seconds' => 150,
                        'preview_path' => "{$slug}/{$file}",
                        'master_path' => "audio/masters/{$slug}-{$file}",
                        'price_cents' => 399,
                    ]
                );
            }
        }
    }
}