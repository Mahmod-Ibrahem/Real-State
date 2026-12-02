<?php

namespace Modules\Compound\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Compound\Database\Factories\DeveloperFactory;
use Spatie\Translatable\HasTranslations;

class Developer extends Model
{
    use HasTranslations, HasFactory;

    public $translatable = ['name'];

    protected $fillable = ['name'];

    public function compounds(): HasMany
    {
        return $this->hasMany(Compound::class);
    }

    protected static function newFactory(): DeveloperFactory
    {
        return DeveloperFactory::new();
    }
}
