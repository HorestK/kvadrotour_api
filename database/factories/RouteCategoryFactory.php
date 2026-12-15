<?php

namespace Database\Factories;

use App\Models\RouteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RouteCategory>
 */
class RouteCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
        ];
    }
}
