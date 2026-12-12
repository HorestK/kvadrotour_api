<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => VehicleCategory::factory(),
            'model' => $this->faker->sentence(),
            'brand' => $this->faker->word(),
            'description' => $this->faker->paragraph(),
            'price_per_hour' => $this->faker->randomFloat(2, 4000, 10000),
            'deposit' => $this->faker->randomFloat(2, 1000, 3000),
            'number_of_seats' => $this->faker->numberBetween(1, 2),
            'age_limit' => $this->faker->randomElement([8, 18]),
        ];
    }
}
