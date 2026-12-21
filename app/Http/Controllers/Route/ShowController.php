<?php

namespace App\Http\Controllers\Route;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\RouteResource;
use App\Models\Route;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function __invoke(Request $request, Route $route)
    {
        return RouteResource::make($route);
    }
}
