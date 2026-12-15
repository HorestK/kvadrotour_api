<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Requests\CatalogRequest;
use App\Http\Resources\Catalog\CatalogResource;

class IndexController extends BaseController
{
    public function __invoke(CatalogRequest $request)
    {
        $data = $request->validated();
        $pagination = $this->service->getProducts($data);
        return CatalogResource::collection($pagination);
    }
}
