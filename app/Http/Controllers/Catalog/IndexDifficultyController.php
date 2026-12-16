<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Resources\Catalog\DifficultyResource;
use Illuminate\Http\Request;

class IndexDifficultyController extends BaseController
{
    public function __invoke(Request $request)
    {
        $difficulties = $this->service->getDifficulties();
        return DifficultyResource::collection($difficulties);
    }
}
