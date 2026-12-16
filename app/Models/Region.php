<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'code', 'latitude', 'longitude'];

    public function indicatorValues(): HasMany
    {
        return $this->hasMany(IndicatorValue::class);
    }
}
