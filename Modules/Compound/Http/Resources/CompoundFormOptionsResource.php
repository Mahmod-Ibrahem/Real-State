<?php

namespace Modules\Compound\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Compound\Models\Developer;
use Modules\Location\Models\Area;
use Modules\Property\Models\Feature;

class CompoundFormOptionsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'developers' => $this->resource['developers']
                ->map(fn (Developer $developer) => ['id' => $developer->id, 'name' => $developer->name])
                ->values(),
            'areas' => $this->resource['areas']
                ->map(fn (Area $area) => ['id' => $area->id, 'name' => "{$area->name} — {$area->city->name}"])
                ->values(),
            'features' => $this->resource['features']
                ->map(fn (Feature $feature) => [
                    'id' => $feature->id,
                    'name' => $feature->featureType ? "{$feature->name} ({$feature->featureType->name})" : $feature->name,
                ])
                ->values(),
        ];
    }
}
