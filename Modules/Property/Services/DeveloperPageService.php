<?php

namespace Modules\Property\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Modules\Compound\Models\Compound;
use Modules\Compound\Models\Developer;
use Modules\Property\Models\PropertyPaymentPlan;

final class DeveloperPageService
{
    /**
     * Every compound of the developer with figures from its listed units (units_count, min_price, from_monthly),
     * derived on every read. Compounds with listed units come first.
     */
    public function compoundsOf(Developer $developer): EloquentCollection
    {
        $listed = fn (Builder $properties) => $properties->active();
        $lowestMonthly = $this->lowestMonthlyByCompound($developer);

        return $developer->compounds()
            ->with('area.city')
            ->withCount(['properties as units_count' => $listed])
            ->withMin(['properties as min_price' => $listed], 'price')
            ->orderByDesc('units_count')
            ->orderBy('id')
            ->get()
            ->each(fn (Compound $compound) => $compound->setAttribute('from_monthly', $lowestMonthly->get($compound->id)));
    }

    /** @return Collection<int, int> the lowest monthly installment, keyed by compound id */
    private function lowestMonthlyByCompound(Developer $developer): Collection
    {
        return PropertyPaymentPlan::query()
            ->whereHas('property', fn (Builder $property) => $property->active()->byDeveloper($developer->id))
            ->with('property:id,price,compound_id')
            ->get()
            ->groupBy(fn (PropertyPaymentPlan $plan) => $plan->property->compound_id)
            ->map(fn (Collection $plans) => $plans->min(
                fn (PropertyPaymentPlan $plan) => $plan->monthlyInstallment((int) $plan->property->price)
            ));
    }
}
