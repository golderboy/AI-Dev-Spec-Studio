<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresetApplyLog extends Model
{
    protected $fillable = [
        'project_id',
        'project_preset_id',
        'apply_mode',
        'applied_fields_json',
        'skipped_fields_json',
    ];

    protected $casts = [
        'applied_fields_json' => 'array',
        'skipped_fields_json' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function preset(): BelongsTo
    {
        return $this->belongsTo(ProjectPreset::class, 'project_preset_id');
    }
}
