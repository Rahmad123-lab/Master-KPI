<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiAssessment extends Model
{
    protected $fillable = [
        'kpi_period_id',
        'user_id',
        'assessor_id',
        'base_score',
        'total_score',
        'grade',
        'status',
        'notes',
        'verified_by',
        'verified_at',
        'published_by',
        'published_at',
        'created_by',
        'revision_reason',
        'returned_by',
        'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'base_score' => 'decimal:2',
            'total_score' => 'decimal:2',
            'verified_at' => 'datetime',
            'published_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    // Periode penilaian
    public function period(): BelongsTo
    {
        return $this->belongsTo(KpiPeriod::class, 'kpi_period_id');
    }

    // Karyawan yang dinilai
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Section Head yang bertanggung jawab atas penilaian
    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }

    // Rincian nilai setiap indikator
    public function details(): HasMany
    {
        return $this->hasMany(KpiAssessmentDetail::class);
    }

    // Pengguna yang memverifikasi / mengajukan penilaian
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Pengguna yang memublikasikan penilaian
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    // Admin yang membuat data penilaian
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Pengguna yang mengembalikan penilaian untuk revisi
    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    // Riwayat seluruh aktivitas review penilaian
    public function reviews(): HasMany
    {
        return $this->hasMany(KpiAssessmentReview::class)
            ->latest();
    }

    // Scope penilaian yang sudah diterbitkan
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope berdasarkan periode
    public function scopeForPeriod($query, int $periodId)
    {
        return $query->where('kpi_period_id', $periodId);
    }
    /**
 * Assessment yang termasuk dalam cakupan Deputy Department Head.
 *
 * Mencakup:
 * 1. Assessment karyawan Kendali dan Pengukuran.
 * 2. Assessment historis yang sudah diverifikasi otomatis.
 *
 * Assessment historis karyawan Maintenance Listrik tetap dapat
 * diakses tanpa mengubah departemen master karyawan.
 */
public function scopeVisibleToDeputy($query)
{
    return $query->where(function ($q) {
        $q->whereHas('employee', function ($employeeQuery) {
            $employeeQuery->whereIn('department', [
                'Kendali dan Pengukuran',
                'Kendali & Pengukuran',
            ]);
        })->orWhereHas('reviews', function ($reviewQuery) {
            $reviewQuery->where('action', 'historical_verified');
        });
    });
}
}
