<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Resources\Catalog\DifficultyResource;
use Illuminate\Http\Request;

class IndexBrandController extends BaseController
{
    public function __invoke(Request $request)
    {
        $brands = $this->service->getBrands();
        return DifficultyResource::collection($brands);
    }
}
