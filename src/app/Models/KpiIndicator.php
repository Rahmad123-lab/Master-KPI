<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiIndicator extends Model
{
    protected $fillable = [
        'indicator_code',
        'indicator_name',
        'category',
        'description',
        'unit',
        'target_value',
        'weight',
        'max_score',
        'sort_order',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'decimal:2',
            'weight' => 'decimal:2',
            'max_score' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Admin yang membuat indikator
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Detail penilaian yang menggunakan indikator ini
    public function assessmentDetails(): HasMany
    {
        return $this->hasMany(KpiAssessmentDetail::class);
    }

    // Pengajuan yang menghasilkan indikator ini
    public function requests(): HasMany
    {
        return $this->hasMany(
            KpiIndicatorRequest::class,
            'approved_indicator_id'
        );
    }

    // Scope untuk mengambil indikator aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
