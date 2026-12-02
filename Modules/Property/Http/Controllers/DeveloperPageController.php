<?php

namespace Modules\Property\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Compound\Models\Developer;
use Modules\Property\Http\Resources\Users\DeveloperCompoundResource;
use Modules\Property\Http\Resources\Users\DeveloperResource;
use Modules\Property\Services\DeveloperPageService;

final class DeveloperPageController extends Controller
{
    public function __construct(private readonly DeveloperPageService $developers)
    {
    }

    public function __invoke(Developer $developer): Response
    {
        return Inertia::render('Users/Developer', [
            'developer' => DeveloperResource::make($developer),
            'compounds' => DeveloperCompoundResource::collection($this->developers->compoundsOf($developer)),
        ]);
    }
}
