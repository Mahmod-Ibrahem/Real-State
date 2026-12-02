<?php

namespace Modules\Compound\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Location\Models\Area;
use Modules\Property\Models\Feature;

final class CompoundFormOptionsService
{
    public function __construct(private readonly DeveloperService $developers)
    {
    }

    /** @return array{developers: Collection, areas: Collection, features: Collection} */
    public function all(): array
    {
        return [
            'developers' => $this->developers->options(),
            'areas' => Area::query()->with('city')->get(),
            'features' => Feature::query()->with('featureType')->get(),
        ];
    }
}
