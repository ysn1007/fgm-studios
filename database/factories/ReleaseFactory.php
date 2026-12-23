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

        return [
            'genre_id' => Release::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'type' => 'single',
            'cover_path' => 'covers/' . fake()->uuid() . '.jpg',
            'release_date' => fake()->date(),
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 year', 'now'),
        ];
    }
}