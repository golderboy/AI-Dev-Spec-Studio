<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiRun extends Model
{
    protected $fillable = ['project_id', 'ai_session_id', 'ai_provider_id', 'mode', 'model', 'status', 'prompt_preview', 'input_prompt', 'masked_prompt', 'response_content', 'output_response', 'input_tokens', 'output_tokens', 'sensitive_findings', 'error_message', 'duration_ms', 'sent_at', 'completed_at'];

    protected $casts = ['sensitive_findings' => 'array', 'sent_at' => 'datetime', 'completed_at' => 'datetime'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AiSession::class, 'ai_session_id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(AiProvider::class, 'ai_provider_id');
    }
}
