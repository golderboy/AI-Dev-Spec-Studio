<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class PhaseDefinition extends Model
{
    public const STATUSES = [
        'Not Started',
        'In Progress',
        'Need Review',
        'Passed',
        'Blocked',
        'Skipped',
    ];

    protected $fillable = [
        'project_id',
        'phase_name',
        'phase_order',
        'description',
        'scope',
        'out_of_scope',
        'definition_of_done',
        'status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function checklistItems(): HasMany
    {
        return $this->hasMany(PhaseChecklistItem::class);
    }

    public function reviewNotes(): MorphMany
    {
        return $this->morphMany(ReviewNote::class, 'reviewable');
    }
}
