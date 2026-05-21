<?php

namespace App\Services;

use App\Models\Project;

class PromptTemplateRenderService
{
    public function render(string $templateContent, Project $project, array $options = []): string
    {
        $project->load(['intake', 'documents', 'healthcarePreset']);
        $values = $this->values($project, $options);

        return preg_replace_callback('/{{\s*([^}]+)\s*}}/', function (array $matches) use ($values) {
            $key = trim($matches[1]);

            return $values[$key] ?? '[Missing: '.$key.']';
        }, $templateContent);
    }

    public function returnMissingPlaceholders(string $content): array
    {
        preg_match_all('/\[Missing: ([^\]]+)\]/', $content, $matches);

        return array_values(array_unique($matches[1] ?? []));
    }

    private function values(Project $project, array $options): array
    {
        $intake = $project->intake;
        $documents = $project->documents->keyBy('filename');

        return [
            'project.name' => $project->name,
            'project.project_type' => $project->type,
            'project.slug' => $project->slug,
            'project.status' => $project->status,
            'project.healthcare_preset' => $project->healthcarePreset?->name,
            'intake.project_goal' => $intake?->project_goal,
            'intake.problem_statement' => $intake?->problem_statement,
            'intake.primary_users' => $intake?->primary_users,
            'intake.secondary_users' => $intake?->secondary_users,
            'intake.data_source' => $intake?->data_source,
            'intake.read_write_mode' => $intake?->read_write_mode,
            'intake.screens_required' => $intake?->screens_required,
            'intake.filters_required' => $intake?->filters_required,
            'intake.reports_required' => $intake?->reports_required,
            'intake.charts_required' => $intake?->charts_required,
            'intake.constraints' => $intake?->constraints,
            'intake.non_goals' => $intake?->non_goals,
            'current_phase.name' => $options['current_phase'] ?? 'Not specified',
            'documents.REQUIREMENTS' => $documents->get('REQUIREMENTS.md')?->content,
            'documents.DESIGN' => $documents->get('DESIGN.md')?->content,
            'documents.SKILL' => $documents->get('SKILL.md')?->content,
            'documents.PROJECT_BRIEF' => $documents->get('PROJECT_BRIEF.md')?->content,
            'documents.CODEX_PROMPT' => $documents->get('CODEX_PROMPT.md')?->content,
        ];
    }
}
