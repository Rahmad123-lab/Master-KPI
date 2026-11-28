<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiAssessmentDetailChange extends Model
{
    protected $fillable = [
        'kpi_assessment_detail_id',
        'actor_id',
        'reason',
        'old_values',
        'new_values',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function detail(): BelongsTo
    {
        return $this->belongsTo(
            KpiAssessmentDetail::class,
            'kpi_assessment_detail_id'
        );
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
