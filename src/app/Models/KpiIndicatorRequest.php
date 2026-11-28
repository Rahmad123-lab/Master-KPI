<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiIndicatorRequest extends Model
{
    protected $fillable = [
        'indicator_name',
        'category',
        'description',
        'unit',
        'target_value',
        'weight',
        'max_score',
        'request_reason',
        'status',
        'requested_by',
        'reviewed_by',
        'approved_indicator_id',
        'review_notes',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'decimal:2',
            'weight' => 'decimal:2',
            'max_score' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    // Karyawan yang mengajukan
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    // Admin yang memeriksa pengajuan
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Indikator yang dibuat jika pengajuan disetujui
    public function approvedIndicator(): BelongsTo
    {
        return $this->belongsTo(
            KpiIndicator::class,
            'approved_indicator_id'
        );
    }

    // Scope pengajuan yang menunggu persetujuan
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
