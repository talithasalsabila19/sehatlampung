<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImportHistory extends Model
{
    protected $fillable = [
        'user_id', 'dataset_id', 'filename', 'file_path', 'status',
        'rows_total', 'rows_imported', 'rows_failed', 'errors',
    ];

    protected function casts(): array
    {
        return ['errors' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(IndicatorValue::class);
    }
}
