<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Difficulty;
use App\Models\RouteCategory;
use App\Models\VehicleCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use SebastianBergmann\Diff\Diff;

class DictionarySeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'ZONGSHEN', 'url' => 'zongshen'],
            ['name' => 'KAYO', 'url' => 'kayo'],
            ['name' => 'Минск', 'url' => 'minsk'],
            ['name' => 'AVM', 'url' => 'avm'],
        ];
        foreach ($brands as $brand) {
            Brand::firstOrCreate(['url' => $brand['url']], $brand);
        }

        $difficulties = [
            ['name' => 'Легкая', 'url' => 'easy'],
            ['name' => 'Средняя', 'url' => 'medium'],
            ['name' => 'Сложная', 'url' => 'hard'],
        ];
        foreach ($difficulties as $difficulty) {
            Difficulty::firstOrCreate(['url' => $difficulty['url']], $difficulty);
        }

        $vehicleCategories = [
            ['name' => 'Одноместный', 'url' => 'one_seat'],
            ['name' => 'Двухместный', 'url' => 'two_seat'],
            ['name' => 'Детский', 'url' => 'for_kids'],
            ['name' => 'Спортивный', 'url' => 'sport'],
            ['name' => 'Утилитарный', 'url' => 'utility'],
        ];
        foreach ($vehicleCategories as $vehicleCategory) {
            VehicleCategory::firstOrCreate(['url' => $vehicleCategory['url']], $vehicleCategory);
        }

        $routeCategories = [
            ['name' => 'Готовый тур', 'url' => 'prepared_tour'],
        ];
        foreach ($routeCategories as $routeCategory) {
            RouteCategory::firstOrCreate(['url' => $routeCategory['url']], $routeCategory);
        }
    }
}
