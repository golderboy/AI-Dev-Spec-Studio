<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectIntake;
use App\Models\ProjectPreset;

class HealthcarePresetService
{
    public function getActiveHealthcarePresets()
    {
        return ProjectPreset::where('is_healthcare', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function buildPreview(Project $project, ProjectPreset $preset): array
    {
        $project->load('intake');
        $defaults = $this->defaults($preset);
        $current = $project->intake;

        return [
            'preset' => $preset,
            'project_type' => $preset->default_project_type,
            'intake_defaults' => $defaults,
            'will_apply' => collect($defaults)->filter(fn ($value, $key) => filled($value) && blank($current?->{$key}))->all(),
            'will_skip' => collect($defaults)->filter(fn ($value, $key) => filled($value) && filled($current?->{$key}))->all(),
            'design_rules' => $preset->default_design_rules,
            'skill_rules' => $preset->default_skill_rules,
            'prompt_rules' => $preset->default_prompt_rules,
            'quality_rules' => $preset->quality_rules_json ?? [],
        ];
    }

    public function applyPreset(Project $project, ProjectPreset $preset, string $applyMode = 'append_missing'): array
    {
        $project->load('intake');
        $intake = $project->intake ?: $project->intake()->create([
            'read_write_mode' => $preset->default_read_write_mode ?: 'Read Only',
            'target_ai_tools' => ['Codex', 'GPT'],
            'export_documents' => ProjectIntake::EXPORT_DOCUMENTS,
        ]);

        $applied = [];
        $skipped = [];
        foreach ($this->defaults($preset) as $field => $value) {
            if (! in_array($field, $intake->getFillable(), true) || blank($value)) {
                continue;
            }

            if ($applyMode === 'replace_selected' || blank($intake->{$field})) {
                $intake->{$field} = $value;
                $applied[$field] = $value;

                continue;
            }

            if ($applyMode === 'append_existing') {
                $intake->{$field} = rtrim((string) $intake->{$field})."\n".$value;
                $applied[$field] = $value;

                continue;
            }

            $skipped[$field] = $intake->{$field};
        }

        $intake->save();
        $project->update([
            'type' => $preset->default_project_type ?: $project->type,
            'healthcare_preset_id' => $preset->id,
        ]);

        $project->presetApplyLogs()->create([
            'project_preset_id' => $preset->id,
            'apply_mode' => $applyMode,
            'applied_fields_json' => $applied,
            'skipped_fields_json' => $skipped,
        ]);

        return ['applied' => $applied, 'skipped' => $skipped];
    }

    private function defaults(ProjectPreset $preset): array
    {
        return array_filter([
            ...(array) ($preset->default_intake_json ?: []),
            'read_write_mode' => $preset->default_read_write_mode ?: data_get($preset->default_intake_json, 'read_write_mode'),
        ], fn ($value) => $value !== null && $value !== '');
    }
}
