<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiPointRule extends Model
{
    protected $fillable = [
        'rule_code',
        'rule_name',
        'description',
        'point_guideline',
        'suggested_points',
        'is_active',
        'sort_order',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'suggested_points' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Administrator yang membuat aturan.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Daftar pengajuan berdasarkan aturan ini.
     */
    public function requests(): HasMany
    {
        return $this->hasMany(
            KpiPointRequest::class,
            'kpi_point_rule_id'
        );
    }

    /**
     * Scope untuk aturan yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
