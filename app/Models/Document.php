<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Document extends Model
{
    public const STATUSES = [
        'Draft',
        'Generated',
        'Edited',
        'Need Review',
        'Ready',
        'Restored',
    ];

    public const MANUAL_STATUSES = [
        'Draft',
        'Need Review',
        'Ready',
    ];

    protected $fillable = [
        'project_id',
        'type',
        'filename',
        'title',
        'content',
        'status',
        'generated_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class)->latest();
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
