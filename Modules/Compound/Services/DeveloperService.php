<?php

namespace Modules\Compound\Services;

use App\Traits\ImagesUtility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Modules\Compound\Exceptions\DeveloperHasCompounds;
use Modules\Compound\Models\Developer;

final class DeveloperService
{
    use ImagesUtility;

    private const IMAGE_TYPE = 'developer';

    public function allForAdmin(): Collection
    {
        return Developer::query()->withCount('compounds')->latest()->get();
    }

    public function options(): Collection
    {
        return Developer::query()->get(['id', 'name']);
    }

    /** Developers with at least one listed unit, for the public search. */
    public function listed(): Collection
    {
        return Developer::query()
            ->whereHas('compounds.properties', fn (Builder $properties) => $properties->active())
            ->get(['id', 'name']);
    }

    public function create(array $data): Developer
    {
        $developer = new Developer($data);
        $developer->logo = $this->storeImage($data['logo'], self::IMAGE_TYPE);
        $developer->save();

        return $developer;
    }

    public function update(Developer $developer, array $data): void
    {
        $previousLogo = $developer->logo;

        $developer->fill($data);
        if (isset($data['logo'])) {
            $developer->logo = $this->storeImage($data['logo'], self::IMAGE_TYPE);
        }
        $developer->save();

        if ($developer->wasChanged('logo')) {
            $this->deleteStoredImage($previousLogo, self::IMAGE_TYPE);
        }
    }

    public function delete(Developer $developer): void
    {
        if ($developer->compounds()->exists()) {
            throw DeveloperHasCompounds::make();
        }

        $developer->delete();
        $this->deleteStoredImage($developer->logo, self::IMAGE_TYPE);
    }
}
