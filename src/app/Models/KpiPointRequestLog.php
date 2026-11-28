<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiPointRequestLog extends Model
{
    protected $fillable = [
        'kpi_point_request_id',
        'old_status',
        'new_status',
        'action_by',
        'notes',
    ];

    /**
     * Pengajuan yang memiliki log ini.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(
            KpiPointRequest::class,
            'kpi_point_request_id'
        );
    }

    /**
     * Pengguna yang melakukan tindakan.
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }
}
