<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiPeriodSetting extends Model
{
    protected $fillable = [
        'kpi_period_id',
        'base_score',
        'minimum_score',
        'maximum_score',
        'rounding_precision',
        'rounding_mode',
        'allow_score_above_base',
        'formula_version',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'base_score' => 'decimal:2',
            'minimum_score' => 'decimal:2',
            'maximum_score' => 'decimal:2',
            'rounding_precision' => 'integer',
            'allow_score_above_base' => 'boolean',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(KpiPeriod::class, 'kpi_period_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}