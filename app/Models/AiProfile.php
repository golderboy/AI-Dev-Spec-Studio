<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiProfile extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'prompt_style',
        'max_prompt_length',
        'supports_long_context',
        'supports_code_execution',
        'supports_file_context',
        'requires_short_instruction',
        'default_output_format',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'supports_long_context' => 'boolean',
        'supports_code_execution' => 'boolean',
        'supports_file_context' => 'boolean',
        'requires_short_instruction' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function promptTemplates(): HasMany
    {
        return $this->hasMany(PromptTemplate::class);
    }

    public function generatedPrompts(): HasMany
    {
        return $this->hasMany(GeneratedPrompt::class);
    }
}
