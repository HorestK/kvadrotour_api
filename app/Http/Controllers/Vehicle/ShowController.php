<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\VehicleResource;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function __invoke(Request $request, Vehicle $vehicle)
    {
        return VehicleResource::make($vehicle);
    }
}
