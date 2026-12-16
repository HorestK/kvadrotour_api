<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Resources\Catalog\VehicleCategoryResource;
use Illuminate\Http\Request;

class IndexVehicleCategoriesController extends BaseController
{
    public function __invoke(Request $request)
    {
        $categories = $this->service->getVehicleCategories();
        return VehicleCategoryResource::collection($categories);
    }
}
