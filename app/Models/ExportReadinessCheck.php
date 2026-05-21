<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportReadinessCheck extends Model
{
    protected $fillable = [
        'project_id',
        'status',
        'score',
        'items_json',
        'checked_at',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
        'items_json' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
