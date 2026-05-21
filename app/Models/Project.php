<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    public const STATUSES = [
        'Draft',
        'Need Info',
        'Ready for AI Review',
        'Ready for Codex',
        'In Development',
        'Done',
        'Archived',
    ];

    public const TYPES = [
        'Dashboard',
        'Report',
        'CRUD Web App',
        'HOSxP SQL Report',
        'Local Web Dashboard',
        'AI Agent',
        'Notification Bot',
        'Figma UI Design',
        'Other',
    ];

    protected $fillable = [
        'name',
        'slug',
        'type',
        'status',
        'summary',
        'healthcare_preset_id',
        'current_workflow_state_id',
    ];

    public function intake(): HasOne
    {
        return $this->hasOne(ProjectIntake::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class)->orderBy('filename');
    }

    public function documentVersions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class);
    }

    public function qualityChecks(): HasMany
    {
        return $this->hasMany(QualityCheck::class);
    }

    public function generatedPrompts(): HasMany
    {
        return $this->hasMany(GeneratedPrompt::class);
    }

    public function promptVersions(): HasMany
    {
        return $this->hasMany(PromptVersion::class);
    }

    public function aiSessions(): HasMany
    {
        return $this->hasMany(AiSession::class);
    }

    public function aiMessages(): HasMany
    {
        return $this->hasMany(AiMessage::class);
    }

    public function aiRuns(): HasMany
    {
        return $this->hasMany(AiRun::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ProjectNote::class);
    }

    public function healthcarePreset(): BelongsTo
    {
        return $this->belongsTo(ProjectPreset::class, 'healthcare_preset_id');
    }

    public function presetApplyLogs(): HasMany
    {
        return $this->hasMany(PresetApplyLog::class);
    }

    public function currentWorkflowState(): BelongsTo
    {
        return $this->belongsTo(WorkflowState::class, 'current_workflow_state_id');
    }

    public function workflowHistories(): HasMany
    {
        return $this->hasMany(ProjectWorkflowHistory::class)->latest('changed_at');
    }

    public function phaseDefinitions(): HasMany
    {
        return $this->hasMany(PhaseDefinition::class)->orderBy('phase_order');
    }

    public function reviewNotes(): HasMany
    {
        return $this->hasMany(ReviewNote::class)->latest();
    }

    public function exportReadinessChecks(): HasMany
    {
        return $this->hasMany(ExportReadinessCheck::class)->latest('checked_at');
    }

    public function latestExportReadiness(): HasOne
    {
        return $this->hasOne(ExportReadinessCheck::class)->latestOfMany('checked_at');
    }
}
