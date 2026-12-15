<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\Route;
use App\Models\RouteAttribute;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleAttribute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Vehicle::factory()->count(10)
            ->has(VehicleAttribute::factory()->count(3), 'attributes')
            ->has(Photo::factory(['is_main' => true]), 'photos')
            ->has(Photo::factory()->count(2), 'photos')
            ->create();

        Route::factory()->count(10)
            ->has(RouteAttribute::factory()->count(4), 'attributes')
            ->has(Photo::factory(['is_main' => true]), 'photos')
            ->has(Photo::factory()->count(2), 'photos')
            ->create();
    }
}
