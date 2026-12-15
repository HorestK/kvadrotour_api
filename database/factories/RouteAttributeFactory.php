<?php

namespace Database\Factories;

use App\Models\Route;
use App\Models\RouteAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RouteAttribute>
 */
class RouteAttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'route_id' => Route::factory(),
            'name' => $this->faker->word(),
            'value' => $this->faker->word(),
        ];
    }
}
