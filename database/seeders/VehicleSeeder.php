<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $brands = Brand::pluck('id', 'url');
        $categories = VehicleCategory::pluck('id', 'url');
        $vehicles = require database_path('seeders/data/vehicles.php');

        foreach ($vehicles as $item)
        {
            $vehicle = Vehicle::updateOrCreate(['name' => $item['name']], [
                'name' => $item['name'],
                'brand_id' => $brands[$item['brand']],
                'category_id' => $categories[$item['category']],
                'description' => $item['description'],
                'age_limit' => $item['age_limit'],
                'price_per_hour' => $item['price_per_hour'],
                'deposit' => $item['deposit'],
                'number_of_seats' => $item['number_of_seats'],
            ]);

            $vehicle->attributes()->delete();
            $vehicle->attributes()->createMany($item['attributes']);

            $vehicle->photos()->delete();
            $vehicle->photos()->createMany($item['photos']);
        }
    }
}
