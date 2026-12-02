<?php

namespace Modules\Property\Models;

use Modules\Compound\Models\Compound;
use Modules\Property\Database\Factories\PropertyFactory;
use Modules\Location\Models\Country;
use Modules\Location\Models\Area;
use Modules\Location\Models\City;
use Modules\Property\Enums\FinishingType;
use Modules\Property\Enums\ListingPurpose;
use Modules\Property\Enums\PropertyStatus;
use Modules\Property\Enums\ReviewStatus;
use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class Property extends Model
{
    use HasTranslations, HasFactory, Sluggable;

    public const MIN_GALLERY_IMAGES = 5;

    protected $fillable = ['slug', 'name', 'description', 'address', 'price', 'bedrooms', 'bathrooms', 'garages', 'year_built', 'size_sqm',
        'google_map', 'is_published', 'property_type_id', 'area_id',
        'city_id', 'property_classification_id', 'purpose', 'status', 'floor', 'country_id', 'maintenance_deposit_percent',
        'finishing', 'delivery_year', 'compound_id', 'requested_compound_name'];
    public $translatable = ['slug', 'name', 'description', 'address','floor'];

    protected $casts = [
        'purpose' => ListingPurpose::class,
        'status' => PropertyStatus::class,
        'finishing' => FinishingType::class,
        'delivery_year' => 'integer',
        'review_status' => ReviewStatus::class,
        'reviewed_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    protected $attributes = [
        'status' => 'available',
        'review_status' => 'pending',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isApproved(): bool
    {
        return $this->review_status === ReviewStatus::Approved;
    }

    /** No delivery year, or one that has arrived. */
    public function isReady(): bool
    {
        return $this->delivery_year === null || $this->delivery_year <= now()->year;
    }

    public function pricePerSquareMetre(): ?int
    {
        if (! $this->purpose->quotesPricePerSquareMetre()) {
            return null;
        }

        return (int) round($this->price / $this->size_sqm);
    }

    public function propertyType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function propertyClassification()
    {
        return $this->belongsTo(PropertyClassifications::class);
    }

    public function area(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function city(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function compound(): BelongsTo
    {
        return $this->belongsTo(Compound::class);
    }

    public function features(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'feature_property');
    }

    public function propertyImages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PropertyImages::class);
    }

    public function paymentPlans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PropertyPaymentPlan::class)->orderBy('id');
    }

    public function favourites()
    {
        return $this->hasMany(Favourite::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where('review_status', ReviewStatus::Approved)
            ->whereRelation('owner', 'under_review', false);
    }

    /** Ready to move, or delivered by the end of $year (this year = ready now). */
    public function scopeDeliveredBy(Builder $query, int $year): Builder
    {
        return $query->where(fn (Builder $query) => $query
            ->whereNull('delivery_year')
            ->orWhere('delivery_year', '<=', $year));
    }

    public function scopeOwnedBy(Builder $query, User $owner): Builder
    {
        return $query->where('owner_id', $owner->id);
    }

    /** What a card's compound line shows. */
    public function scopeWithCompound(Builder $query): Builder
    {
        return $query->with(['compound:id,slug,name,developer_id', 'compound.developer:id,slug,name']);
    }

    public function scopeInCompound(Builder $query, Compound $compound): Builder
    {
        return $query->where('compound_id', $compound->id);
    }

    public function scopeByDeveloper(Builder $query, int $developerId): Builder
    {
        return $query->whereRelation('compound', 'developer_id', $developerId);
    }


    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    // Factories outside Database\Factories aren't found by convention (ARCHITECTURE.md, Adding a module)
    protected static function newFactory(): PropertyFactory
    {
        return PropertyFactory::new();
    }
}
