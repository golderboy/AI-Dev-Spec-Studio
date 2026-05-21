<?php

namespace App\Services;

use App\Models\Project;

class ReviewSummaryService
{
    public function __construct(
        private readonly ExportReadinessService $readiness,
        private readonly PhaseDefinitionService $phases,
    ) {}

    public function generate(Project $project): string
    {
        $project->load([
            'currentWorkflowState',
            'intake',
            'documents',
            'generatedPrompts',
            'qualityChecks',
            'phaseDefinitions.checklistItems',
            'reviewNotes',
            'latestExportReadiness',
        ]);

        $readiness = $this->readiness->latestOrRun($project);
        $currentPhase = $project->phaseDefinitions->first(fn ($phase) => in_array($phase->status, ['In Progress', 'Need Review', 'Blocked'], true))
            ?: $project->phaseDefinitions->first();

        $lines = [
            '# Review Summary',
            '',
            '## Project',
            "- Name: {$project->name}",
            "- Type: {$project->type}",
            "- Status: {$project->status}",
            '- Workflow State: '.($project->currentWorkflowState?->name ?: 'Intake'),
            '',
            '## Current Phase',
            $currentPhase ? "- {$currentPhase->phase_name}: {$currentPhase->status} ({$this->phases->completionPercent($currentPhase)}% DoD)" : '- No phase definition found.',
            '',
            '## Export Readiness',
            "- Status: {$readiness['status']}",
            "- Score: {$readiness['score']}",
            '',
            '## Documents',
            $project->documents->map(fn ($doc) => "- {$doc->filename}: {$doc->status}, version {$doc->latestVersionNumber()}")->implode("\n") ?: '- No documents.',
            '',
            '## Prompts',
            $project->generatedPrompts->map(fn ($prompt) => "- {$prompt->filename}: {$prompt->status}, version {$prompt->latestVersionNumber()}")->implode("\n") ?: '- No generated prompts.',
            '',
            '## Open Critical/High Review Notes',
            $project->reviewNotes
                ->whereIn('status', ['open', 'in_progress'])
                ->whereIn('severity', ['critical', 'high'])
                ->map(fn ($note) => "- [{$note->severity}] {$note->title}: {$note->content}")
                ->implode("\n") ?: '- None.',
            '',
            '## Readiness Checklist',
        ];

        foreach ($readiness['items'] as $item) {
            $lines[] = "- {$item['status']} [{$item['severity']}] {$item['key']}: {$item['message']}";
        }

        return implode("\n", $lines)."\n";
    }
}
