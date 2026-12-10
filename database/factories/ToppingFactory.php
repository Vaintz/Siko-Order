<?php

namespace Database\Factories;

use App\Models\Topping;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Topping> */
class ToppingFactory extends Factory
{
    protected $model = Topping::class;

    public function definition(): array
    {
        return ['name' => fake()->unique()->words(2, true), 'extra_price' => fake()->numberBetween(0, 10000), 'is_available' => true];
    }
}
