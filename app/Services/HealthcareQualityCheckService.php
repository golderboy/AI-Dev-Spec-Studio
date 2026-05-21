<?php

namespace App\Services;

use App\Models\Project;

class HealthcareQualityCheckService
{
    public function run(Project $project): array
    {
        $project->load(['intake', 'documents', 'healthcarePreset']);
        if (! $project->healthcarePreset?->is_healthcare) {
            return [];
        }

        $isHosxp = $project->healthcarePreset->slug === 'hosxp-sql-report' || str_contains($project->type, 'HOSxP');

        return array_values(array_filter([
            $this->check('healthcare_context', 'Healthcare context identified', true, 'Healthcare preset is applied.'),
            $this->check('patient_data_safety', 'Patient data safety constraints', str_contains((string) $project->intake?->constraints, 'patient') || str_contains((string) $project->intake?->constraints, 'Patient'), 'Add explicit patient data safety constraints.', 'critical'),
            $this->check('read_only_mode', 'Read-only mode confirmed', $project->intake?->read_write_mode === 'Read Only', 'Healthcare presets should default to read-only.', 'critical'),
            $this->check('clinical_ui_rules', 'Clinical UI rules included', $this->documentsContain($project, 'Clinical UI Rules'), 'Regenerate DESIGN.md after applying preset.', 'warning', 'warning'),
            $isHosxp ? $this->check('hosxp_select_only', 'HOSxP SELECT-only rule', $this->documentsContain($project, 'SELECT-only') || str_contains((string) $project->intake?->constraints, 'SELECT'), 'HOSxP reports must include SELECT-only SQL rule.', 'critical') : null,
            $isHosxp ? $this->check('hosxp_known_tables', 'Known HOSxP tables/fields', filled($project->intake?->known_tables) && filled($project->intake?->known_fields), 'Specify known HOSxP tables and fields or ask the user before SQL design.', 'warning', 'warning') : null,
        ]));
    }

    private function check(string $key, string $label, bool $passed, string $message, string $severity = 'critical', string $failStatus = 'fail'): array
    {
        return [
            'checklist_key' => $key,
            'checklist_label' => $label,
            'status' => $passed ? 'pass' : $failStatus,
            'severity' => $passed ? 'info' : $severity,
            'message' => $passed ? 'Healthcare rule is satisfied.' : $message,
        ];
    }

    private function documentsContain(Project $project, string $needle): bool
    {
        return $project->documents->contains(fn ($document) => str_contains($document->content, $needle));
    }
}
