<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\Route;
use App\Models\RouteAttribute;
use App\Models\RouteCategory;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleAttribute;
use App\Models\VehicleCategory;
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

        VehicleCategory::factory()->forEachSequence(
            ['name' => 'Одноместный', 'url' => 'one_seat'],
            ['name' => 'Двухместный', 'url' => 'two_seat'],
            ['name' => 'Детский', 'url' => 'for_kids'],
            ['name' => 'Спортивный', 'url' => 'sport'],
            ['name' => 'Утилитарный', 'url' => 'utility'],
        )->has(Vehicle::factory()->count(2)
                ->has(VehicleAttribute::factory()->count(3), 'attributes')
                ->has(Photo::factory(['is_main' => true]), 'photos')
                ->has(Photo::factory()->count(2), 'photos'),
            'vehicles'
            )->create();

        RouteCategory::factory()->forEachSequence(
            ['name' => 'Готовый тур', 'url' => 'prepared_tour'],
        )->has(Route::factory()->count(2)
            ->has(RouteAttribute::factory()->count(4), 'attributes')
            ->has(Photo::factory(['is_main' => true]), 'photos')
            ->has(Photo::factory()->count(2), 'photos'),
            'routes'
        )->create();
    }
}
