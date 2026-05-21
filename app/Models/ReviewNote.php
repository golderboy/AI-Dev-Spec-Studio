<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ReviewNote extends Model
{
    public const STATUSES = [
        'open',
        'in_progress',
        'resolved',
        'wont_fix',
    ];

    public const SEVERITIES = [
        'info',
        'low',
        'medium',
        'high',
        'critical',
    ];

    public const SOURCE_TYPES = [
        'manual',
        'quality_gate',
        'ai_review',
        'codex_review',
    ];

    protected $fillable = [
        'project_id',
        'title',
        'content',
        'reviewable_type',
        'reviewable_id',
        'status',
        'severity',
        'source_type',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function reviewable(): MorphTo
    {
        return $this->morphTo();
    }
}
