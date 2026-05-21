<?php

namespace App\Services;

use App\Models\Project;

class HealthcarePromptRuleService
{
    public function buildRules(Project $project): string
    {
        $preset = $project->healthcarePreset;
        if (! $preset?->is_healthcare) {
            return '';
        }

        return trim($preset->default_prompt_rules ?: $this->baseRules());
    }

    public function buildCodexHealthcareRules(Project $project): string
    {
        $rules = $this->buildRules($project);

        return $rules ? "## Healthcare Safety Rules\n".$rules : '';
    }

    public function buildFigmaHealthcareRules(Project $project): string
    {
        if (! $project->healthcarePreset?->is_healthcare) {
            return '';
        }

        return "## Healthcare UI Style\nClean hospital dashboard UI\nClinical blue theme\nReadable data table\nSummary cards\nClear filter bar\nAccessible status badges\nNo playful style\nRed only for errors/critical/destructive";
    }

    private function baseRules(): string
    {
        return "Healthcare Safety Rules:\n- Do not use real patient data in examples.\n- Do not send patient-identifiable data to external AI.\n- Keep reports and dashboards read-only unless explicitly required.\n- For HOSxP SQL reports, use SELECT-only SQL.\n- Do not generate destructive SQL.\n- Keep UI readable and clinical.";
    }
}
