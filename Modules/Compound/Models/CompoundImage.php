<?php

namespace Modules\Compound\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompoundImage extends Model
{
    protected $fillable = ['image'];

    public function compound(): BelongsTo
    {
        return $this->belongsTo(Compound::class);
    }
}
