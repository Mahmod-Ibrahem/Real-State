<?php

namespace Modules\Property\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection as BaseCollection;
use Modules\Property\Models\Feature;
use Modules\Property\Models\Property;

final class PropertyDetailService
{
    private const RELATED_LIMIT = 6;

    public function findListed(string $slug): Property
    {
        return Property::query()
            ->active()
            ->whereJsonContainsLocales('slug', [app()->getLocale(), config('app.fallback_locale')], $slug)
            ->with([
                'propertyImages',
                'paymentPlans',
                'compound:id,slug,name,image,developer_id',
                'compound.developer:id,slug,name,logo',
                'owner' => fn (BelongsTo $owner) => $owner
                    ->select(['id', 'name', 'avatar', 'phone', 'phone_verified_at', 'whatsapp_phone', 'created_at'])
                    ->withCount(['properties as listed_properties_count' => fn (Builder $properties) => $properties->active()]),
            ])
            ->firstOrFail();
    }

    public function relatedTo(Property $property): Collection
    {
        return Property::query()
            ->active()
            ->where('property_type_id', $property->property_type_id)
            ->whereKeyNot($property->getKey())
            ->with('propertyImages')
            ->withCompound()
            ->limit(self::RELATED_LIMIT)
            ->get();
    }

    /** @return BaseCollection<string, Collection<int, Feature>> */
    public function featuresByType(Property $property): BaseCollection
    {
        return $property->features()
            ->whereHas('featureType')
            ->with('featureType')
            ->get()
            ->groupBy('featureType.name');
    }
}
