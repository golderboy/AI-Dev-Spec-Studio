<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptVersion extends Model
{
    protected $fillable = [
        'generated_prompt_id',
        'project_id',
        'version_number',
        'content',
        'status',
        'created_by_mode',
    ];

    public function generatedPrompt(): BelongsTo
    {
        return $this->belongsTo(GeneratedPrompt::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
