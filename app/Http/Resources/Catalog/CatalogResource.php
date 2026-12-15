<?php

namespace App\Http\Resources\Catalog;

use App\Models\Route;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return match(true) {
            $this->resource instanceof Vehicle => VehicleResource::make($this->resource)->toArray($request),
            $this->resource instanceof Route => RouteResource::make($this->resource)->toArray($request),
            default => [],
        };
    }
}
