<?php

namespace Modules\Property\Http\Resources\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static $wrap = false;
    public function toArray(Request $request): array
    {
         return [
        'id' => $this->id,
        'slug' => $this->slug,
        'name' => $this->name,
        'size_sqm' => $this->size_sqm,
        'bedrooms' => $this->bedrooms,
        'bathrooms' => $this->bathrooms,
        'price' => $this->price,
        'price_per_sqm' => $this->pricePerSquareMetre(),
        'image_url' => $this->image,
        'status' => $this->status->badge(),
        'finishing' => ['id' => $this->finishing->value, 'name' => $this->finishing->label()],
        'delivery' => ['ready' => $this->isReady(), 'year' => $this->isReady() ? null : $this->delivery_year],
        'compound' => CompoundSummaryResource::make($this->whenLoaded('compound')),
        'owner' => OwnerResource::make($this->whenLoaded('owner')),
    ];
    }
}
