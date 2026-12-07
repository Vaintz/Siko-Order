<?php

namespace Database\Factories;

use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Level> */
class LevelFactory extends Factory
{
    protected $model = Level::class;

    public function definition(): array
    {
        return ['name' => fake()->unique()->words(2, true), 'extra_price' => fake()->numberBetween(0, 5000), 'is_available' => true];
    }
}
