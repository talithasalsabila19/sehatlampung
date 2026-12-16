<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = ['data_source_id', 'title', 'slug', 'description', 'year', 'is_simulated', 'status'];

    protected function casts(): array
    {
        return ['is_simulated' => 'boolean'];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(DataSource::class, 'data_source_id');
    }

    public function indicators(): HasMany
    {
        return $this->hasMany(Indicator::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(IndicatorValue::class);
    }
}
