<?php

use App\Http\Controllers\Catalog\IndexCategoriesController;
use App\Http\Controllers\Catalog\IndexController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/catalog', IndexController::class)->name('catalog.index');
Route::get('/categories', IndexCategoriesController::class);
