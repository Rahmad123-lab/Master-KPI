<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiPeriod extends Model
{
    protected $fillable = [
        'period_name',
        'month',
        'year',
        'start_date',
        'end_date',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'month' => 'integer',
            'year' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Admin yang membuat periode KPI.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Semua penilaian dalam periode ini.
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'kpi_period_id');
    }

    /**
     * Semua riwayat impor Excel dalam periode ini.
     */
    public function importBatches(): HasMany
    {
        return $this->hasMany(KpiImportBatch::class, 'kpi_period_id');
    }

    /**
     * Semua peserta dalam periode KPI ini.
     */
    public function participants(): HasMany
    {
        return $this->hasMany(KpiPeriodParticipant::class, 'kpi_period_id');
    }
}
