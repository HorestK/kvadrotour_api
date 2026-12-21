<?php

use App\Http\Controllers\Catalog\IndexBrandController;
use App\Http\Controllers\Catalog\IndexController;
use App\Http\Controllers\Catalog\IndexDifficultyController;
use App\Http\Controllers\Catalog\IndexRouteCategoriesController;
use App\Http\Controllers\Catalog\IndexVehicleCategoriesController;
use App\Http\Controllers\Vehicle\ShowController as VehicleShowController;
use App\Http\Controllers\Route\ShowController as RouteShowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/catalog', IndexController::class)->name('catalog.index');
Route::get('/categories/vehicle', IndexVehicleCategoriesController::class)
    ->name('vehicle_categories.index');
Route::get('/categories/route', IndexRouteCategoriesController::class)
    ->name('route_categories.index');
Route::get('/brands', IndexBrandController::class)->name('brands.index');
Route::get('/difficulties', IndexDifficultyController::class)->name('difficulties.index');
Route::get('/vehicles/{vehicle}', VehicleShowController::class)->name('vehicles.show');
Route::get('/routes/{route}', RouteShowController::class)->name('routes.show');
