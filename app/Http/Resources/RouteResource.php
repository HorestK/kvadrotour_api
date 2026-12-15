<?php

namespace App\Http\Resources;

use Database\Factories\PhotoFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RouteResource extends JsonResource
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
            'description' => $this->description,
            'category' => RouteCategoryResource::make($this->category),
            'attributes' => RouteAttributeResource::collection($this->attributes),
            'photos' => PhotoResource::collection($this->photos),
            'difficulty' => $this->difficulty,
            'distance' => $this->distance,
            'duration' => $this->duration,
            'number_of_seats' => $this->number_of_seats,
            'age_limit' => $this->age_limit,
        ];
    }
}
