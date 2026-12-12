<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Models\VehicleAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VehicleAttribute>
 */
class VehicleAttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'name' => $this->faker->word(),
            'value' => $this->faker->word(),
        ];
    }
}
