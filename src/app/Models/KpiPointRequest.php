<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiPointRequest extends Model
{
    protected $fillable = [
        'request_number',
        'kpi_period_id',
        'kpi_point_rule_id',
        'employee_id',
        'submitted_by',
        'event_date',
        'title',
        'description',
        'proposed_points',
        'approved_points',
        'status',
        'reviewed_by',
        'submitted_at',
        'reviewed_at',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'proposed_points' => 'decimal:2',
            'approved_points' => 'decimal:2',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Periode KPI pengajuan.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(KpiPeriod::class, 'kpi_period_id');
    }

    /**
     * Aturan penambahan point.
     */
    public function rule(): BelongsTo
    {
        return $this->belongsTo(
            KpiPointRule::class,
            'kpi_point_rule_id'
        );
    }

    /**
     * Karyawan penerima point.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Pengguna yang mengajukan.
     */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Penilai atau admin yang memeriksa.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Bukti dokumentasi pengajuan.
     */
    public function evidences(): HasMany
    {
        return $this->hasMany(
            KpiPointEvidence::class,
            'kpi_point_request_id'
        );
    }

    /**
     * Riwayat perubahan status.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(
            KpiPointRequestLog::class,
            'kpi_point_request_id'
        );
    }

    /**
     * Scope pengajuan yang telah disetujui.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
