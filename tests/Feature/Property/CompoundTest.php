<?php

namespace Tests\Feature\Property;

use App\Models\User;
use App\Services\OwnerRegistrationService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Arr;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Modules\Compound\Models\Compound;
use Modules\Compound\Models\Developer;
use Modules\Location\Models\Area;
use Modules\Property\Models\Feature;
use Modules\Property\Models\Property;
use Modules\Property\Models\PropertyClassifications;
use Modules\Property\Models\PropertyType;
use Modules\Property\Services\PropertyPaymentPlanService;
use Tests\TestCase;

class CompoundTest extends TestCase
{
    use RefreshDatabase;

    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->storagePath = sys_get_temp_dir() . '/qeima-test-storage-' . uniqid();
        $this->app->useStoragePath($this->storagePath);
        $this->seed(PermissionSeeder::class);
        Notification::fake();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storagePath);

        parent::tearDown();
    }

    public function test_an_admin_creates_a_compound_with_cover_gallery_and_amenities_and_removes_a_photo(): void
    {
        $admin = $this->admin();
        $developer = Developer::factory()->create();
        $area = Area::factory()->create();
        $amenities = Feature::factory()->count(2)->create();

        $this->actingAs($admin)->post(route('admin.compounds.store'), [
            'name' => 'Palm Crescent',
            'description' => '<p>Gardens and pools.</p>',
            'developer_id' => $developer->id,
            'area_id' => $area->id,
            'feature_ids' => $amenities->pluck('id')->all(),
            'image' => UploadedFile::fake()->image('cover.jpg', 1200, 900),
            'gallery_images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ])->assertRedirect(route('admin.compounds.index'))->assertSessionHasNoErrors();

        $compound = Compound::sole();
        $this->assertSame('palm-crescent', $compound->slug);
        $this->assertCount(2, $compound->images);
        $this->assertEqualsCanonicalizing($amenities->pluck('id')->all(), $compound->features->pluck('id')->all());

        $removed = $compound->images->first();
        $this->put(route('admin.compounds.update', $compound), [
            'name' => 'Palm Crescent',
            'description' => '<p>Gardens and pools.</p>',
            'developer_id' => $developer->id,
            'area_id' => $area->id,
            'removed_image_ids' => [$removed->id],
        ])->assertSessionHasNoErrors();

        $this->assertSame(1, $compound->images()->count());
        $this->assertFileDoesNotExist($this->storedFile($removed->image));
    }

    public function test_a_property_can_only_join_a_compound_in_its_own_area(): void
    {
        $payload = $this->propertyPayload();
        $elsewhere = Compound::factory()->create();
        $here = Compound::factory()->in(Area::find($payload['area_id']))->create();

        $this->actingAs($this->admin())
            ->post(route('admin.properties.store'), [...$payload, 'compound_id' => $elsewhere->id])
            ->assertSessionHasErrors('compound_id');

        $this->post(route('admin.properties.store'), [...$payload, 'compound_id' => $here->id])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Property::sole()->compound->is($here));
    }

    public function test_an_owner_requests_a_missing_compound_and_linking_one_clears_the_request(): void
    {
        $payload = $this->propertyPayload();

        $this->actingAs(User::factory()->create()->assignRole(OwnerRegistrationService::ROLE))
            ->post(route('supplier.properties.store'), [...$payload, 'requested_compound_name' => 'Palm Crescent'])
            ->assertSessionHasNoErrors();

        $property = Property::sole();
        $this->assertNull($property->compound_id);
        $this->assertSame('Palm Crescent', $property->requested_compound_name);

        $compound = Compound::factory()->in(Area::find($payload['area_id']))->create();
        $this->actingAs($this->admin())->put(route('admin.properties.update', $property), [
            ...Arr::except($payload, ['image', 'gallery_images']),
            'compound_id' => $compound->id,
            'requested_compound_name' => 'Palm Crescent',
        ])->assertSessionHasNoErrors();

        $property->refresh();
        $this->assertTrue($property->compound->is($compound));
        $this->assertNull($property->requested_compound_name);
    }

    public function test_the_listing_filters_by_compound_and_by_developer(): void
    {
        $developer = Developer::factory()->create();
        $first = Compound::factory()->for($developer)->create();
        $second = Compound::factory()->for($developer)->create();
        $other = Compound::factory()->create();

        $inFirst = $this->listedIn($first);
        $inSecond = $this->listedIn($second);
        $this->listedIn($other);
        Property::factory()->create(['is_published' => true]);

        $this->assertListingIds(['compound' => $first->id], [$inFirst->id]);
        $this->assertListingIds(['developer' => $developer->id], [$inFirst->id, $inSecond->id]);

        $this->get(route('listing.index', ['compound' => $first->id]))
            ->assertInertia(fn ($page) => $page
                ->where('properties.data.0.compound.slug', $first->slug)
                ->where('properties.data.0.compound.developer.name', $developer->name));
    }

    public function test_the_compound_page_derives_its_figures_from_listed_units_only(): void
    {
        $compound = Compound::factory()->create();

        $plans = app(PropertyPaymentPlanService::class);
        $cheap = $this->listedIn($compound, ['purpose' => 'sale', 'price' => 1200000]);
        $plans->sync($cheap, [['down_payment_percent' => 0, 'installment_years' => 10, 'installment_frequency' => 'monthly']]);
        $dear = $this->listedIn($compound, ['purpose' => 'sale', 'price' => 3000000]);
        $plans->sync($dear, [['down_payment_percent' => 10, 'installment_years' => 5, 'installment_frequency' => 'quarterly']]);

        Property::factory()->create(['compound_id' => $compound->id, 'area_id' => $compound->area_id, 'is_published' => false, 'price' => 1]);
        Property::factory()->pending()->create(['compound_id' => $compound->id, 'area_id' => $compound->area_id, 'price' => 1]);
        Property::factory()->ownedBy(User::factory()->create(['under_review' => true]))
            ->create(['compound_id' => $compound->id, 'area_id' => $compound->area_id, 'is_published' => true, 'price' => 1]);

        $this->get(route('compounds.show', $compound->slug))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Users/Compound')
                ->where('compound.name', $compound->name)
                ->where('stats.units', 2)
                ->where('stats.min_price', 1200000)
                ->where('stats.max_price', 3000000)
                ->where('stats.from_monthly', 10000)
                ->missing('stats.delivery')
                ->has('properties.data', 2));
    }

    public function test_a_compound_page_opens_without_listed_units_and_unknown_slugs_are_404(): void
    {
        $compound = Compound::factory()->create();

        $this->get(route('compounds.show', $compound->slug))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('stats.units', 0)->where('stats.from_monthly', null));

        $this->get(route('compounds.show', 'no-such-compound'))->assertNotFound();
    }

    public function test_the_developer_page_lists_every_compound_with_figures_from_listed_units(): void
    {
        $developer = Developer::factory()->create();
        $empty = Compound::factory()->for($developer)->create();
        $busy = Compound::factory()->for($developer)->create();
        Compound::factory()->create();

        $cheap = $this->listedIn($busy, ['purpose' => 'sale', 'price' => 1200000]);
        app(PropertyPaymentPlanService::class)->sync($cheap, [
            ['down_payment_percent' => 0, 'installment_years' => 10, 'installment_frequency' => 'monthly'],
        ]);
        $this->listedIn($busy, ['purpose' => 'sale', 'price' => 3000000]);
        Property::factory()->create(['compound_id' => $empty->id, 'area_id' => $empty->area_id, 'is_published' => false, 'price' => 1]);

        $this->get(route('developers.show', $developer->slug))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Users/Developer')
                ->where('developer.name', $developer->name)
                ->has('compounds.data', 2)
                ->where('compounds.data.0.slug', $busy->slug)
                ->where('compounds.data.0.units', 2)
                ->where('compounds.data.0.min_price', 1200000)
                ->where('compounds.data.0.from_monthly', 10000)
                ->where('compounds.data.1.slug', $empty->slug)
                ->where('compounds.data.1.units', 0)
                ->where('compounds.data.1.min_price', null)
                ->where('compounds.data.1.from_monthly', null));

        $this->get(route('developers.show', 'no-such-developer'))->assertNotFound();
    }

    public function test_parents_with_children_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $compound = Compound::factory()->create();
        $this->listedIn($compound);

        $this->actingAs($admin)->delete(route('admin.developers.destroy', $compound->developer_id))
            ->assertSessionHasErrors('database');
        $this->delete(route('admin.compounds.destroy', $compound))->assertSessionHasErrors('database');
        $this->assertModelExists($compound);

        $empty = Compound::factory()->create();
        $this->delete(route('admin.compounds.destroy', $empty))->assertSessionHasNoErrors();
        $this->assertModelMissing($empty);
    }

    public function test_compound_admin_routes_need_their_permissions(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.compounds.index'))->assertForbidden();
        $this->get(route('admin.developers.index'))->assertForbidden();
        $this->post(route('admin.developers.store'), ['name' => 'X'])->assertForbidden();
    }

    private function listedIn(Compound $compound, array $attributes = []): Property
    {
        return Property::factory()->create([
            'compound_id' => $compound->id,
            'area_id' => $compound->area_id,
            'is_published' => true,
            ...$attributes,
        ]);
    }

    private function assertListingIds(array $query, array $expected): void
    {
        $this->get(route('listing.index', $query))->assertInertia(fn ($page) => $page->where('properties.data',
            fn ($rows) => collect($rows)->pluck('id')->sort()->values()->all() === collect($expected)->sort()->values()->all()));
    }

    private function storedFile(string $url): string
    {
        return storage_path('app/public' . str_replace(url('storage'), '', $url));
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole(PermissionSeeder::SUPER_ADMIN);
    }

    private function propertyPayload(): array
    {
        $area = Area::factory()->create()->load('city');

        return [
            'name' => 'Sunny Apartment',
            'description' => '<p>Close to the metro.</p>',
            'price' => 1500000,
            'address' => '12 Nile Street',
            'size_sqm' => 120,
            'country_id' => $area->city->country_id,
            'city_id' => $area->city_id,
            'area_id' => $area->id,
            'property_type_id' => PropertyType::factory()->create()->id,
            'property_classification_id' => PropertyClassifications::factory()->create()->id,
            'purpose' => 'sale',
            'status' => 'available',
            'finishing' => 'fully_finished',
            'feature_ids' => [Feature::factory()->create()->id],
            'image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            'gallery_images' => array_map(
                fn (int $i) => UploadedFile::fake()->image("room-{$i}.jpg", 800, 600),
                range(1, Property::MIN_GALLERY_IMAGES),
            ),
        ];
    }
}
