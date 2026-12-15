<?php

namespace App\Http\Resources\Catalog;

use App\Models\RouteCategory;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return match(true) {
            $this->resource instanceof VehicleCategory => VehicleCategoryResource::make($this->resource)->toArray($request),
            $this->resource instanceof RouteCategory => RouteCategoryResource::make($this->resource)->toArray($request),
            default => [],
        };
    }
}
