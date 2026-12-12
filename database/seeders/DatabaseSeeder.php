<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleAttribute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Vehicle::factory()->count(10)
            ->has(VehicleAttribute::factory()->count(4), 'attributes')
            ->has(Photo::factory()->count(3), 'photos')
            ->create();
    }
}
