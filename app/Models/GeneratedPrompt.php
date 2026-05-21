<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class GeneratedPrompt extends Model
{
    public const STATUSES = [
        'Draft',
        'Generated',
        'Edited',
        'Need Review',
        'Ready',
        'Archived',
        'Restored',
    ];

    protected $fillable = [
        'project_id',
        'ai_profile_id',
        'prompt_template_id',
        'prompt_type',
        'target_ai',
        'filename',
        'title',
        'content',
        'status',
        'current_phase',
        'source_documents',
        'generated_at',
    ];

    protected $casts = [
        'source_documents' => 'array',
        'generated_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function aiProfile(): BelongsTo
    {
        return $this->belongsTo(AiProfile::class);
    }

    public function promptTemplate(): BelongsTo
    {
        return $this->belongsTo(PromptTemplate::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PromptVersion::class)->latest();
    }

    public function latestVersionNumber(): int
    {
        return (int) $this->versions()->max('version_number');
    }

    public function reviewNotes(): MorphMany
    {
        return $this->morphMany(ReviewNote::class, 'reviewable');
    }
}
