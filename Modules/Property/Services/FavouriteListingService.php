<?php

namespace Modules\Property\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Property\Models\Property;

final class FavouriteListingService
{
    /** @param list<int> $propertyIds */
    public function listed(array $propertyIds): Collection
    {
        return Property::query()
            ->active()
            ->whereKey($propertyIds)
            ->with(['propertyImages', 'owner:id,name,avatar,phone_verified_at,created_at'])
            ->withCompound()
            ->get();
    }
}
