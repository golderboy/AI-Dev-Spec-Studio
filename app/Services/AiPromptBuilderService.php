<?php

namespace App\Services;

use App\Models\Project;

class AiPromptBuilderService
{
    public function __construct(
        private readonly AiModeInstructionService $instructions,
        private readonly ExportReadinessService $readiness,
    ) {}

    public function build(Project $project, string $mode, array $contextOptions, ?string $userMessage): string
    {
        $project->load(['intake', 'documents', 'generatedPrompts', 'qualityChecks', 'currentWorkflowState', 'phaseDefinitions.checklistItems', 'reviewNotes']);
        $parts = ['# AI Assisted Builder Prompt', '## Mode Instruction', $this->instructions->instruction($mode)];

        $parts[] = '## Project';
        $parts[] = "Name: {$project->name}\nType: {$project->type}\nStatus: {$project->status}";

        if (in_array('intake', $contextOptions, true) && $project->intake) {
            $parts[] = '## Intake Data';
            $parts[] = collect($project->intake->getAttributes())->except(['id', 'project_id', 'created_at', 'updated_at'])->map(fn ($value, $key) => $key.': '.(is_array($value) ? json_encode($value) : $value))->implode("\n");
        }

        $documentMap = ['project_brief' => 'PROJECT_BRIEF.md', 'requirements' => 'REQUIREMENTS.md', 'design' => 'DESIGN.md', 'skill' => 'SKILL.md', 'workflow' => 'WORKFLOW.md'];
        foreach ($documentMap as $option => $filename) {
            if (in_array($option, $contextOptions, true)) {
                $content = $project->documents->firstWhere('filename', $filename)?->content;
                $parts[] = "## {$filename}";
                $parts[] = $content ?: '[Missing document]';
            }
        }

        if (in_array('generated_prompts', $contextOptions, true)) {
            $parts[] = '## Generated Prompts';
            $parts[] = $project->generatedPrompts->map(fn ($prompt) => "### {$prompt->filename}\n{$prompt->content}")->implode("\n\n") ?: '[Missing generated prompts]';
        }

        if (in_array('quality_gate', $contextOptions, true)) {
            $parts[] = '## Quality Gate Result';
            $parts[] = $project->qualityChecks->map(fn ($check) => "- {$check->checklist_label}: {$check->status} - {$check->message}")->implode("\n") ?: '[Quality gate not run]';
        }

        if (in_array('workflow_summary', $contextOptions, true)) {
            $parts[] = '## Workflow Summary';
            $parts[] = 'Current workflow state: '.($project->currentWorkflowState?->name ?: 'Intake');
        }

        if (in_array('phase_definitions', $contextOptions, true)) {
            $parts[] = '## Phase Definitions';
            $parts[] = $project->phaseDefinitions->map(fn ($phase) => "### {$phase->phase_name}\nStatus: {$phase->status}\nScope: {$phase->scope}\nOut of scope: {$phase->out_of_scope}\nDoD: {$phase->definition_of_done}")->implode("\n\n") ?: '[No phases]';
        }

        if (in_array('review_notes', $contextOptions, true)) {
            $parts[] = '## Review Notes';
            $parts[] = $project->reviewNotes->map(fn ($note) => "- [{$note->severity}/{$note->status}] {$note->title}: {$note->content}")->implode("\n") ?: '[No review notes]';
        }

        if (in_array('export_readiness', $contextOptions, true)) {
            $result = $this->readiness->latestOrRun($project);
            $parts[] = '## Export Readiness Result';
            $parts[] = $this->readiness->toMarkdown($result);
        }

        $parts[] = '## User Message';
        $parts[] = $userMessage ?: '[No extra user message]';

        return implode("\n\n", $parts);
    }
}
