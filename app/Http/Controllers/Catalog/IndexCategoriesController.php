<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Resources\Catalog\CategoriesResource;
use Illuminate\Http\Request;

class IndexCategoriesController extends BaseController
{
    public function __invoke(Request $request)
    {
        $categories = $this->service->getCategories();
        return CategoriesResource::collection($categories);
    }
}
