<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromptTemplate extends Model
{
    public const TYPES = [
        'GPT_ANALYSIS_PROMPT',
        'CODEX_BUILD_PROMPT',
        'CODEX_REVIEW_PROMPT',
        'BMS_AI_SHORT_PROMPT',
        'FIGMA_UI_PROMPT',
        'GENERAL_AI_DEV_PROMPT',
    ];

    protected $fillable = [
        'ai_profile_id',
        'name',
        'prompt_type',
        'filename',
        'content',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function aiProfile(): BelongsTo
    {
        return $this->belongsTo(AiProfile::class);
    }

    public function generatedPrompts(): HasMany
    {
        return $this->hasMany(GeneratedPrompt::class);
    }
}
