<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectIntake extends Model
{
    public const READ_WRITE_MODES = [
        'Read Only',
        'Read + Write',
        'SQL Only',
        'Design Only',
        'Other',
    ];

    public const TARGET_AI_TOOLS = [
        'GPT',
        'Codex',
        'BMS AI',
        'Figma AI',
        'Other AI Dev',
    ];

    public const EXPORT_DOCUMENTS = [
        'PROJECT_BRIEF.md',
        'REQUIREMENTS.md',
        'DESIGN.md',
        'SKILL.md',
        'WORKFLOW.md',
        'CODEX_PROMPT.md',
        'GPT_PROMPT.md',
        'BMS_AI_PROMPT.md',
        'FIGMA_PROMPT.md',
    ];

    protected $fillable = [
        'project_id',
        'problem_statement',
        'project_goal',
        'primary_users',
        'secondary_users',
        'data_source',
        'read_write_mode',
        'known_tables',
        'known_fields',
        'screens_required',
        'filters_required',
        'reports_required',
        'charts_required',
        'constraints',
        'non_goals',
        'target_ai_tools',
        'export_documents',
        'notes',
    ];

    protected $casts = [
        'target_ai_tools' => 'array',
        'export_documents' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
