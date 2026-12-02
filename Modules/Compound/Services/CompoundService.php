<?php

namespace Modules\Compound\Services;

use App\Traits\ImagesUtility;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Compound\Exceptions\CompoundHasProperties;
use Modules\Compound\Models\Compound;

final class CompoundService
{
    use ImagesUtility;

    private const PER_PAGE = 10;
    private const IMAGE_TYPE = 'compound';

    public function __construct(private readonly CompoundGalleryService $gallery)
    {
    }

    public function paginateForAdmin(?string $search): LengthAwarePaginator
    {
        return Compound::query()
            ->with(['developer:id,name', 'area.city'])
            ->withCount('properties')
            ->when($search, fn (Builder $query) => $query->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    public function loadForEdit(Compound $compound): Compound
    {
        return $compound->load(['features', 'images']);
    }

    /** Every compound, for the property form's select (filtered by area in the browser). */
    public function options(): Collection
    {
        return Compound::query()->get(['id', 'name', 'area_id']);
    }

    /** Compounds with at least one listed unit, for the public search. */
    public function listed(): Collection
    {
        return Compound::query()
            ->whereHas('properties', fn (Builder $properties) => $properties->active())
            ->get(['id', 'name', 'developer_id']);
    }

    public function create(array $data): Compound
    {
        return DB::transaction(function () use ($data): Compound {
            $compound = new Compound($data);
            $compound->image = $this->storeImage($data['image'], self::IMAGE_TYPE);
            $compound->save();

            $compound->features()->sync($data['feature_ids'] ?? []);
            $this->gallery->add($compound, $data['gallery_images'] ?? []);

            return $compound;
        });
    }

    public function update(Compound $compound, array $data): void
    {
        $previousImage = $compound->image;

        DB::transaction(function () use ($compound, $data): void {
            $compound->fill($data);
            if (isset($data['image'])) {
                $compound->image = $this->storeImage($data['image'], self::IMAGE_TYPE);
            }
            $compound->save();

            $compound->features()->sync($data['feature_ids'] ?? []);
            $this->gallery->remove($compound, $data['removed_image_ids'] ?? []);
            $this->gallery->add($compound, $data['gallery_images'] ?? []);
        });

        if ($compound->wasChanged('image')) {
            $this->deleteStoredImage($previousImage, self::IMAGE_TYPE);
        }
    }

    public function delete(Compound $compound): void
    {
        if ($compound->properties()->exists()) {
            throw CompoundHasProperties::make();
        }

        DB::transaction(function () use ($compound): void {
            $this->gallery->clear($compound);
            $compound->delete();
        });

        $this->deleteStoredImage($compound->image, self::IMAGE_TYPE);
    }
}
