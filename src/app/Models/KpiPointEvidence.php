<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiPointEvidence extends Model
{
    protected $table = 'kpi_point_evidences';

    protected $fillable = [
        'kpi_point_request_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    /**
     * Pengajuan yang memiliki bukti ini.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(
            KpiPointRequest::class,
            'kpi_point_request_id'
        );
    }

    /**
     * Pengguna yang mengunggah bukti.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
