<?php

namespace Modules\Compound\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompoundListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'image' => $this->image,
            'developer' => $this->developer->name,
            'area' => $this->area->name,
            'city' => $this->area->city->name,
            'properties_count' => $this->properties_count,
        ];
    }
}
