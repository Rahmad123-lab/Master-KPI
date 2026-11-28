<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiAssessmentReview extends Model
{
    protected $fillable = [
        'kpi_assessment_id',
        'actor_id',
        'action',
        'notes',
    ];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(
            KpiAssessment::class,
            'kpi_assessment_id'
        );
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
