<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'nik',
    'email',
    'password',
    'role',
    'level',
    'category',
    'position',
    'division',
    'department',
    'join_date',
    'employment_status',
    'must_change_password',
    'is_kpi_assessor',
    'kpi_supervisor_id',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'join_date' => 'date',
            'must_change_password' => 'boolean',
            'is_kpi_assessor' => 'boolean',
        ];
    }

    // ROLE DAN STATUS KARYAWAN

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function isActive(): bool
    {
        return $this->employment_status === 'active';
    }

    // RELASI PENANGGUNG JAWAB KPI

        /**
         * Section Head yang bertanggung jawab atas karyawan ini.
         */
        public function kpiSupervisor(): BelongsTo
        {
            return $this->belongsTo(
                User::class,
                'kpi_supervisor_id'
            );
        }

        // HAK AKSES PENILAIAN KPI

        /**
         * Memeriksa apakah pengguna merupakan Section Head
         * yang berwenang melakukan verifikasi KPI.
         */
        public function isKpiSectionHead(): bool
        {
            return $this->role === 'employee'
                && $this->is_kpi_assessor
                && $this->position === 'Section Head'
                && $this->isActive();
        }

        /**
         * Memeriksa apakah pengguna merupakan Deputy Department Head
         * yang berwenang melakukan persetujuan akhir dan publikasi KPI.
         */
        public function isKpiDeputyApprover(): bool
        {
            return $this->role === 'employee'
                && $this->is_kpi_assessor
                && $this->position === 'Deputy Department Head'
                && $this->isActive();
        }

        /**
         * Daftar karyawan yang menjadi tanggung jawab Section Head.
         */
        public function kpiSubordinates(): HasMany
        {
            return $this->hasMany(
                User::class,
                'kpi_supervisor_id'
            );
        }

    // RELASI PENILAIAN KPI

    public function kpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class);
    }

    public function createdKpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'created_by');
    }

    public function verifiedKpiAssessments(): HasMany
    {
        return $this->hasMany(KpiAssessment::class, 'verified_by');
    }

    // RELASI MASTER KPI

    public function createdKpiPeriods(): HasMany
    {
        return $this->hasMany(KpiPeriod::class, 'created_by');
    }

    public function createdKpiIndicators(): HasMany
    {
        return $this->hasMany(KpiIndicator::class, 'created_by');
    }

    // RELASI PESERTA PERIODE KPI

    public function kpiPeriodParticipants(): HasMany
    {
        return $this->hasMany(KpiPeriodParticipant::class, 'user_id');
    }

    // RELASI IMPOR EXCEL

    public function importedKpiBatches(): HasMany
    {
        return $this->hasMany(KpiImportBatch::class, 'imported_by');
    }

    public function verifiedKpiBatches(): HasMany
    {
        return $this->hasMany(KpiImportBatch::class, 'verified_by');
    }

    // RELASI PENGAJUAN INDIKATOR

    public function requestedKpiIndicators(): HasMany
    {
        return $this->hasMany(
            KpiIndicatorRequest::class,
            'requested_by'
        );
    }

    public function reviewedKpiIndicators(): HasMany
    {
        return $this->hasMany(
            KpiIndicatorRequest::class,
            'reviewed_by'
        );
    }


    // RELASI PENAMBAHAN POINT KPI

    /**
     * Pengajuan point yang diterima karyawan.
     */
    public function receivedKpiPointRequests(): HasMany
    {
        return $this->hasMany(
            KpiPointRequest::class,
            'employee_id'
        );
    }

    /**
     * Pengajuan point yang dibuat oleh pengguna.
     */
    public function submittedKpiPointRequests(): HasMany
    {
        return $this->hasMany(
            KpiPointRequest::class,
            'submitted_by'
        );
    }

    /**
     * Pengajuan point yang diperiksa pengguna.
     */
    public function reviewedKpiPointRequests(): HasMany
    {
        return $this->hasMany(
            KpiPointRequest::class,
            'reviewed_by'
        );
    }

    /**
     * Aturan point yang dibuat pengguna.
     */
    public function createdKpiPointRules(): HasMany
    {
        return $this->hasMany(
            KpiPointRule::class,
            'created_by'
        );
    }

    /**
     * Eviden yang diunggah pengguna.
     */
    public function uploadedKpiPointEvidences(): HasMany
    {
        return $this->hasMany(
            KpiPointEvidence::class,
            'uploaded_by'
        );
    }

    /**
     * Aktivitas audit log pengguna.
     */
    public function kpiPointRequestLogs(): HasMany
    {
        return $this->hasMany(
            KpiPointRequestLog::class,
            'action_by'
        );
    }

}
