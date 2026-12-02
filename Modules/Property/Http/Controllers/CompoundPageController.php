<?php

namespace Modules\Property\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Compound\Models\Compound;
use Modules\Property\Http\Resources\Users\CompoundResource;
use Modules\Property\Http\Resources\Users\PropertyResource;
use Modules\Property\Services\CompoundPageService;

final class CompoundPageController extends Controller
{
    public function __construct(private readonly CompoundPageService $compounds)
    {
    }

    public function __invoke(Compound $compound): Response
    {
        return Inertia::render('Users/Compound', [
            'compound' => CompoundResource::make($this->compounds->load($compound)),
            'stats' => $this->compounds->statsFor($compound),
            'amenities' => $this->compounds->amenitiesByType($compound)
                ->map(fn (Collection $features) => $features->map->only(['id', 'name'])),
            'properties' => PropertyResource::collection($this->compounds->paginateUnitsOf($compound)),
        ]);
    }
}
