<?php

namespace Modules\Compound\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Compound\Database\Factories\CompoundFactory;
use Modules\Location\Models\Area;
use Modules\Property\Models\Feature;
use Modules\Property\Models\Property;
use Spatie\Translatable\HasTranslations;

class Compound extends Model
{
    use HasTranslations, HasFactory, Sluggable;

    public $translatable = ['name', 'description'];

    protected $fillable = ['name', 'description', 'developer_id', 'area_id'];

    public function developer(): BelongsTo
    {
        return $this->belongsTo(Developer::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CompoundImage::class)->orderBy('id');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'compound_feature')->withTimestamps();
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function sluggable(): array
    {
        return ['slug' => ['source' => 'name']];
    }

    protected static function newFactory(): CompoundFactory
    {
        return CompoundFactory::new();
    }
}
