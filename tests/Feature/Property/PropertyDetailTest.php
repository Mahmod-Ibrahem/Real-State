<?php

namespace Tests\Feature\Property;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Property\Models\Property;
use Tests\TestCase;

class PropertyDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_a_listed_property_opens_with_only_listed_related_properties(): void
    {
        $property = Property::factory()->create(['is_published' => true]);
        $related = Property::factory()->create(['is_published' => true, 'property_type_id' => $property->property_type_id]);
        Property::factory()->create(['is_published' => false, 'property_type_id' => $property->property_type_id]);

        $this->get(route('listing.show', $property->slug))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Users/PropertyDetails')
                ->where('property.id', $property->id)
                ->has('relatedProperties.data', 1)
                ->where('relatedProperties.data.0.id', $related->id));
    }

    public function test_sale_properties_show_a_price_per_square_metre_and_rentals_do_not(): void
    {
        $sale = Property::factory()->create(['is_published' => true, 'purpose' => 'sale', 'price' => 5400000, 'size_sqm' => 120]);
        $rental = Property::factory()->create(['is_published' => true, 'purpose' => 'rent', 'price' => 25000, 'size_sqm' => 120]);

        $this->get(route('listing.show', $sale->slug))
            ->assertInertia(fn ($page) => $page->where('property.size_sqm', 120)->where('property.price_per_sqm', 45000));

        $this->get(route('listing.show', $rental->slug))
            ->assertInertia(fn ($page) => $page->where('property.price_per_sqm', null));
    }

    public function test_properties_that_are_not_listed_are_not_found(): void
    {
        $unpublished = Property::factory()->create(['is_published' => false]);
        $pending = Property::factory()->pending()->create();
        $ownerUnderReview = Property::factory()->ownedBy(User::factory()->underReview()->create())
            ->create(['is_published' => true]);

        foreach ([$unpublished, $pending, $ownerUnderReview] as $property) {
            $this->get(route('listing.show', $property->slug))->assertNotFound();
        }
    }
}
