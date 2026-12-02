<?php

namespace Modules\Compound\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompoundResource extends JsonResource
{
    public static $wrap = false;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'developer_id' => $this->developer_id,
            'area_id' => $this->area_id,
            'image' => $this->image,
            'feature_ids' => $this->features->pluck('id'),
        ];
    }
}
