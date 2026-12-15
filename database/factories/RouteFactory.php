<?php

namespace Database\Factories;

use App\Models\Route;
use App\Models\RouteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Route>
 */
class RouteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => RouteCategory::factory(),
            'name' => $this->faker->word(),
            'description' => $this->faker->paragraph(),
            'difficulty' => $this->faker->randomElement(['Easy', 'Medium', 'Hard']),
            'distance' => $this->faker->randomFloat(1, 10, 10),
            'duration' => $this->faker->numberBetween(1, 8),
            'price_per_hour' => $this->faker->randomFloat(2, 1000, 10000),
            'age_limit' => $this->faker->randomElement([6, 16, 18]),
        ];
    }
}
