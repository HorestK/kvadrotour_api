<?php

namespace Database\Seeders;

use App\Models\Difficulty;
use App\Models\Route;
use App\Models\RouteCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $categories = RouteCategory::pluck('id', 'url');
        $difficulties = Difficulty::pluck('id', 'url');
        $routes = require database_path('seeders/data/routes.php');

        foreach ($routes as $item)
        {
            $route = Route::updateOrCreate(['name' => $item['name']], [
                'name' => $item['name'],
                'description' => $item['description'],
                'category_id' => $categories[$item['category']],
                'difficulty_id' => $difficulties[$item['difficulty']],
                'distance' => $item['distance'],
                'duration' => $item['duration'],
                'price_per_hour' => $item['price_per_hour'],
                'age_limit' => $item['age_limit'],
            ]);

            $route->attributes()->delete();
            $route->attributes()->createMany($item['attributes']);

            $route->photos()->delete();
            $route->photos()->createMany($item['photos']);
        }
    }
}
