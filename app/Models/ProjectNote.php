<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectNote extends Model
{
    protected $fillable = ['project_id', 'ai_message_id', 'title', 'content', 'source_type', 'source_id'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function aiMessage(): BelongsTo
    {
        return $this->belongsTo(AiMessage::class);
    }
}
