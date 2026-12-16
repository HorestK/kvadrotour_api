<?php

use App\Http\Controllers\Catalog\IndexBrandController;
use App\Http\Controllers\Catalog\IndexCategoryController;
use App\Http\Controllers\Catalog\IndexController;
use App\Http\Controllers\Catalog\IndexDifficultyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/catalog', IndexController::class)->name('catalog.index');
Route::get('/categories', IndexCategoryController::class)->name('categories.index');
Route::get('/brands', IndexBrandController::class)->name('brands.index');
Route::get('/difficulties', IndexDifficultyController::class)->name('difficulties.index');
