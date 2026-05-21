<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhaseChecklistItem extends Model
{
    public const STATUSES = [
        'pending',
        'passed',
        'failed',
        'waived',
    ];

    protected $fillable = [
        'phase_definition_id',
        'item_label',
        'is_required',
        'status',
        'evidence_note',
        'checked_at',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
        'is_required' => 'boolean',
    ];

    public function phaseDefinition(): BelongsTo
    {
        return $this->belongsTo(PhaseDefinition::class);
    }
}
