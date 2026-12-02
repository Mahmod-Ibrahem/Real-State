<?php

namespace Modules\Compound\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Compound\Database\Factories\DeveloperFactory;
use Spatie\Translatable\HasTranslations;

class Developer extends Model
{
    use HasTranslations, HasFactory, Sluggable;

    public $translatable = ['name', 'description'];

    protected $fillable = ['name', 'description'];

    public function compounds(): HasMany
    {
        return $this->hasMany(Compound::class);
    }

    public function sluggable(): array
    {
        return ['slug' => ['source' => 'name']];
    }

    protected static function newFactory(): DeveloperFactory
    {
        return DeveloperFactory::new();
    }
}
