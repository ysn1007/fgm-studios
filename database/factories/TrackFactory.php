<?php

namespace Database\Factories;

use App\Models\Track;
use App\Models\Release;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{

    public function definition(): array
    {

        $title = ucwords(fake()->words(3, true));

        return [
            'release_id' => Release::factory(),
            'title' => $title,
            'duration_seconds' => fake()->numberBetween(120, 280),
            'preview_path' => 'preview/' . fake()->uuid() . '.mp3',
            'master_path' => 'master/' . fake()->uuid() . '.wav',
            'price_cents' => fake()->randomElement([299, 349, 399, 449, 499, 799, 999]),
            'sort_order' => fake()->numberBetween(1, 12),
        ];

    }
}