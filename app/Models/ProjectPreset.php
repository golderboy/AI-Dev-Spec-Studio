<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectPreset extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'default_project_type',
        'default_read_write_mode',
        'default_intake_json',
        'default_design_rules',
        'default_skill_rules',
        'default_prompt_rules',
        'quality_rules_json',
        'is_healthcare',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'default_intake_json' => 'array',
        'quality_rules_json' => 'array',
        'is_healthcare' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function applyLogs(): HasMany
    {
        return $this->hasMany(PresetApplyLog::class);
    }
}
