<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeNameAlias extends Model
{
    protected $fillable = [
        'user_id',
        'alias_name',
        'normalized_alias',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
