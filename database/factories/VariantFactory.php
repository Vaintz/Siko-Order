<?php

namespace Database\Factories;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Variant> */
class VariantFactory extends Factory
{
    protected $model = Variant::class;

    public function definition(): array
    {
        return ['name' => fake()->unique()->words(2, true), 'description' => fake()->sentence(), 'base_price' => fake()->numberBetween(10000, 30000), 'is_available' => true];
    }
}
