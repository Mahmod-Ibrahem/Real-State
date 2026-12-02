<?php

namespace Modules\Property\Http\Resources\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** A property's compound on cards and the property page. */
class CompoundSummaryResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'image' => $this->whenHas('image'),
            'developer' => $this->whenLoaded('developer', fn () => [
                'slug' => $this->developer->slug,
                'name' => $this->developer->name,
                'logo' => $this->developer->logo,
            ]),
        ];
    }
}
