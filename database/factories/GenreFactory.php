<?php

namespace Database\Factories;


use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Genre>
 */
class GenreFactory extends Factory
{

    public function definition(): array
    {

        $genres = [
            'ChillFunk',
            'CyberChill',
            'ChillHop',
            'DeepWork',
            'Lo-Fi Beats',
            'Ambient',

        ];

        $name = fake()->unique()->randomElement($genres);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}