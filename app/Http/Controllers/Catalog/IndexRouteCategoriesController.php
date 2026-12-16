<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Resources\Catalog\RouteCategoryResource;
use Illuminate\Http\Request;

class IndexRouteCategoriesController extends BaseController
{
    public function __invoke(Request $request)
    {
        $categories = $this->service->getRouteCategories();
        return RouteCategoryResource::collection($categories);
    }
}
