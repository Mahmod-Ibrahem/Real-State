<?php

namespace Modules\Property\Http\Resources\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** A compound card on the developer page, with figures from its listed units. */
class DeveloperCompoundResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'image' => $this->image,
            'location' => $this->whenLoaded('area', fn () => "{$this->area->name}, {$this->area->city->name}"),
            'units' => (int) $this->units_count,
            'min_price' => $this->min_price === null ? null : (int) $this->min_price,
            'from_monthly' => $this->from_monthly,
        ];
    }
}
