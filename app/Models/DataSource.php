<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataSource extends Model
{
    protected $fillable = ['name', 'url', 'description', 'license', 'checked_at'];

    protected function casts(): array
    {
        return ['checked_at' => 'date'];
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(IndicatorValue::class);
    }
}
