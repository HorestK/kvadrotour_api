<?php

namespace App\Http\Resources\Catalog;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'brand' => BrandResource::make($this->brand),
            'description' => $this->description,
            'photos' => PhotoResource::collection($this->photos),
            'category' => VehicleCategoryResource::make($this->category),
            'attributes' => VehicleAttributeResource::collection($this->attributes),
            'pricePerHour' => $this->price_per_hour,
            'deposit' => $this->deposit,
            'numberOfSeats' => $this->number_of_seats,
            'ageLimit' => $this->age_limit,
        ];
    }
}
