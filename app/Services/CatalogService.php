<?php

namespace App\Services;

use App\Http\Filters\RouteFilter;
use App\Http\Filters\VehicleFilter;
use App\Models\Brand;
use App\Models\Difficulty;
use App\Models\Route;
use App\Models\RouteCategory;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class CatalogService
{
    public function getProducts(array $data): LengthAwarePaginator
    {
        $sortName = $data['sort_by'] ?? null;
        $objectName = $data['object_name'] ?? null;

        if ($objectName === 'vehicle' || $objectName === null) {
            $vehicleFilter = app()->make(VehicleFilter::class, [
                'queryParams' => array_filter($data)
            ]);
            $vehicles = Vehicle::query()->where('is_active', 1)->filter($vehicleFilter)->get();
        }

        if ($objectName === 'route' || $objectName === null) {
            $routesFilter = app()->make(RouteFilter::class, [
                'queryParams' => array_filter($data)
            ]);
            $routes = Route::where('is_active', 1)->filter($routesFilter)->get();
        }

        $merged = $objectName === null ? $vehicles->concat($routes)->values()
            : ($objectName === 'vehicle' ? $vehicles : $routes);

        if (isset($sortName)) {
            if ($sortName === 'high_to_low') $merged = $merged->sortByDesc('price_per_hour');
            if ($sortName === 'low_to_high') $merged = $merged->sortBy('price_per_hour');
            if ($sortName === 'name_a_to_z') $merged = $merged->sortBy('name');
            if ($sortName === 'name_z_to_a') $merged = $merged->sortByDesc('name');
        }

        $perPage = 6;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $merged->slice( ($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($currentItems, $merged->count(), $perPage, $page);
    }

    public function getCategories()
    {
        $vehicleCategories = VehicleCategory::all();
        $routeCategories = RouteCategory::all();

        $merged = $vehicleCategories->concat($routeCategories)->values();
        return $merged;
    }

    public function getBrands()
    {
        return Brand::all();
    }

    public function getDifficulties()
    {
        return Difficulty::all();
    }
}
