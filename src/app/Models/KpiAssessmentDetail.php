<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiAssessmentDetail extends Model
{
    protected $fillable = [
        'kpi_assessment_id',
        'kpi_indicator_id',
        'indicator_code',
        'indicator_name',
        'category',
        'target_value',
        'actual_value',
        'unit',
        'weight',
        'score',
        'notes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'decimal:2',
            'actual_value' => 'decimal:2',
            'weight' => 'decimal:2',
            'score' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    // Penilaian utama
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(
            KpiAssessment::class,
            'kpi_assessment_id'
        );
    }

    // Master indikator KPI
    public function indicator(): BelongsTo
    {
        return $this->belongsTo(
            KpiIndicator::class,
            'kpi_indicator_id'
        );
    }

    // Riwayat koreksi detail KPI
    public function changes(): HasMany
    {
        return $this->hasMany(
            KpiAssessmentDetailChange::class,
            'kpi_assessment_detail_id'
        )->latest();
    }
}
