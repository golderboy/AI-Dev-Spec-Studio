<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiSession extends Model
{
    protected $fillable = ['project_id', 'title', 'session_type', 'mode', 'status', 'context_options', 'archived_at'];

    protected $casts = ['context_options' => 'array', 'archived_at' => 'datetime'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(AiMessage::class);
    }

    public function runs(): HasMany
    {
        return $this->hasMany(AiRun::class);
    }
}
