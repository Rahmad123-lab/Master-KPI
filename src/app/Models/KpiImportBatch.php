<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiImportBatch extends Model
{
    protected $fillable = [
        'kpi_period_id',
        'file_name',
        'file_path',
        'total_rows',
        'success_rows',
        'failed_rows',
        'status',
        'notes',
        'imported_by',
        'imported_at',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'total_rows' => 'integer',
            'success_rows' => 'integer',
            'failed_rows' => 'integer',
            'imported_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    // Periode KPI yang diimpor
    public function period(): BelongsTo
    {
        return $this->belongsTo(KpiPeriod::class, 'kpi_period_id');
    }

    // Admin yang melakukan impor
    public function importer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }

    // Admin yang memverifikasi hasil impor
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scope berdasarkan status impor
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
