<?php

namespace Modules\Compound\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Compound\Http\Requests\IndexCompoundRequest;
use Modules\Compound\Http\Requests\StoreCompoundRequest;
use Modules\Compound\Http\Requests\UpdateCompoundRequest;
use Modules\Compound\Http\Resources\CompoundFormOptionsResource;
use Modules\Compound\Http\Resources\CompoundImageResource;
use Modules\Compound\Http\Resources\CompoundListResource;
use Modules\Compound\Http\Resources\CompoundResource;
use Modules\Compound\Models\Compound;
use Modules\Compound\Services\CompoundFormOptionsService;
use Modules\Compound\Services\CompoundService;

final class CompoundController extends Controller
{
    public function __construct(
        private readonly CompoundService $compounds,
        private readonly CompoundFormOptionsService $formOptions,
    ) {
    }

    public function index(IndexCompoundRequest $request): Response
    {
        return Inertia::render('Admin/Compounds/Index', [
            'compounds' => CompoundListResource::collection($this->compounds->paginateForAdmin($request->search())),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Compounds/Create', $this->formProps($request));
    }

    public function store(StoreCompoundRequest $request): RedirectResponse
    {
        $this->compounds->create($request->validated());

        return to_route('admin.compounds.index');
    }

    public function edit(Request $request, Compound $compound): Response
    {
        $compound = $this->compounds->loadForEdit($compound);

        return Inertia::render('Admin/Compounds/Edit', [
            ...$this->formProps($request),
            'compound' => CompoundResource::make($compound),
            'gallery' => CompoundImageResource::collection($compound->images)->resolve($request),
        ]);
    }

    public function update(UpdateCompoundRequest $request, Compound $compound): RedirectResponse
    {
        $this->compounds->update($compound, $request->validated());

        return to_route('admin.compounds.index');
    }

    public function destroy(Compound $compound): RedirectResponse
    {
        $this->compounds->delete($compound);

        return to_route('admin.compounds.index');
    }

    private function formProps(Request $request): array
    {
        return CompoundFormOptionsResource::make($this->formOptions->all())->resolve($request);
    }
}
