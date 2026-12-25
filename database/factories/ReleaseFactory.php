<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\Release;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Release>
 */
class ReleaseFactory extends Factory
{
    public function definition(): array
    {
        $title = ucwords(fake()->words(3, true));
        $artist = fake()->name();

        return [
            'genre_id' => Genre::factory(),
            'artist' => $artist,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'type' => 'single',
            'cover_path' => 'covers/' . fake()->uuid() . '.jpg',
            'release_date' => fake()->date(),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}