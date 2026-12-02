<?php

namespace Modules\Compound\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Compound\Http\Requests\StoreDeveloperRequest;
use Modules\Compound\Http\Requests\UpdateDeveloperRequest;
use Modules\Compound\Http\Resources\DeveloperResource;
use Modules\Compound\Models\Developer;
use Modules\Compound\Services\DeveloperService;

final class DeveloperController extends Controller
{
    public function __construct(private readonly DeveloperService $developers)
    {
    }

    public function index(): Response
    {
        return Inertia::render('Admin/Developers/Index', [
            'developers' => DeveloperResource::collection($this->developers->allForAdmin()),
        ]);
    }

    public function store(StoreDeveloperRequest $request): RedirectResponse
    {
        $this->developers->create($request->validated());

        return back();
    }

    public function update(UpdateDeveloperRequest $request, Developer $developer): RedirectResponse
    {
        $this->developers->update($developer, $request->validated());

        return back();
    }

    public function destroy(Developer $developer): RedirectResponse
    {
        $this->developers->delete($developer);

        return back();
    }
}
