<?php

namespace Modules\Property\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Modules\Compound\Models\Compound;
use Modules\Property\Models\Feature;
use Modules\Property\Models\Property;
use Modules\Property\Models\PropertyPaymentPlan;

final class CompoundPageService
{
    private const PER_PAGE = 10;

    public function load(Compound $compound): Compound
    {
        return $compound->load(['developer', 'area.city', 'images']);
    }

    /** @return Collection<string, Collection<int, Feature>> */
    public function amenitiesByType(Compound $compound): Collection
    {
        return $compound->features()
            ->whereHas('featureType')
            ->with('featureType')
            ->get()
            ->groupBy('featureType.name');
    }

    public function paginateUnitsOf(Compound $compound): LengthAwarePaginator
    {
        return $this->listedUnitsOf($compound)
            ->with(['propertyType', 'paymentPlans', 'owner:id,name,avatar,phone_verified_at,created_at'])
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    /**
     * Figures over the compound's listed units only, derived on every read so they follow the units.
     *
     * @return array{units: int, min_price: ?int, max_price: ?int, from_monthly: ?int, delivery: array{ready: bool, years: list<int>}}
     */
    public function statsFor(Compound $compound): array
    {
        $prices = $this->listedUnitsOf($compound)
            ->selectRaw('count(*) as units, min(price) as min_price, max(price) as max_price')
            ->toBase()
            ->first();

        return [
            'units' => (int) $prices->units,
            'min_price' => $prices->min_price === null ? null : (int) $prices->min_price,
            'max_price' => $prices->max_price === null ? null : (int) $prices->max_price,
            'from_monthly' => $this->lowestMonthlyInstallment($compound),
            'delivery' => [
                'ready' => $this->listedUnitsOf($compound)->deliveredBy(now()->year)->exists(),
                'years' => $this->listedUnitsOf($compound)
                    ->where('delivery_year', '>', now()->year)
                    ->distinct()
                    ->orderBy('delivery_year')
                    ->pluck('delivery_year')
                    ->all(),
            ],
        ];
    }

    private function lowestMonthlyInstallment(Compound $compound): ?int
    {
        return PropertyPaymentPlan::query()
            ->whereHas('property', fn (Builder $property) => $property->active()->inCompound($compound))
            ->with('property:id,price')
            ->get()
            ->min(fn (PropertyPaymentPlan $plan) => $plan->monthlyInstallment((int) $plan->property->price));
    }

    private function listedUnitsOf(Compound $compound): Builder
    {
        return Property::query()->active()->inCompound($compound);
    }
}
