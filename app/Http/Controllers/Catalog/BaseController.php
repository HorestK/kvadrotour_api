<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;

class BaseController extends Controller
{
    public $service;

    public function __construct(CatalogService $service){
        $this->service = $service;
    }
}
