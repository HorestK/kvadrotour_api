<?php

namespace App\Http\Resources;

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
            'brand' => $this->brand,
            'description' => $this->description,
            'photos' => PhotoResource::collection($this->photos),
            'category' => VehicleCategoryResource::make($this->category),
            'attributes' => VehicleAttributeResource::collection($this->attributes),
            'price_per_hour' => $this->price_per_hour,
            'deposit' => $this->deposit,
            'number_of_seats' => $this->number_of_seats,
            'age_limit' => $this->age_limit,
        ];
    }
}
