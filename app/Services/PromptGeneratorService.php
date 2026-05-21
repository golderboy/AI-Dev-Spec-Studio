<?php

namespace App\Services;

use App\Models\AiProfile;
use App\Models\GeneratedPrompt;
use App\Models\Project;
use App\Models\PromptTemplate;

class PromptGeneratorService
{
    public function __construct(
        private readonly PromptTemplateRenderService $renderer,
        private readonly PromptVersionService $versions,
        private readonly HealthcarePromptRuleService $healthcareRules,
        private readonly ExportReadinessService $readiness,
    ) {}

    public function generate(Project $project, string $promptType, AiProfile $profile, array $options = []): GeneratedPrompt
    {
        $template = PromptTemplate::where('prompt_type', $promptType)
            ->where('is_active', true)
            ->firstOrFail();

        $content = $this->renderer->render($template->content, $project, $options);
        $healthcareBlock = $this->healthcareRules->buildCodexHealthcareRules($project);
        if ($healthcareBlock) {
            $content .= "\n\n".$healthcareBlock;
            if (str_contains($promptType, 'FIGMA') || str_contains(strtolower($profile->slug), 'figma')) {
                $content .= "\n\n".$this->healthcareRules->buildFigmaHealthcareRules($project);
            }
        }
        $content .= "\n\n".$this->buildWorkflowContext($project);
        $filename = $this->buildFilename($template, $promptType);

        $prompt = GeneratedPrompt::firstOrCreate(
            ['project_id' => $project->id, 'filename' => $filename],
            [
                'ai_profile_id' => $profile->id,
                'prompt_template_id' => $template->id,
                'prompt_type' => $promptType,
                'target_ai' => $profile->name,
                'title' => $template->name,
                'content' => '',
                'status' => 'Draft',
                'current_phase' => $options['current_phase'] ?? null,
                'source_documents' => $options['source_documents'] ?? [],
            ]
        );

        $prompt->update([
            'ai_profile_id' => $profile->id,
            'prompt_template_id' => $template->id,
            'prompt_type' => $promptType,
            'target_ai' => $profile->name,
            'title' => $template->name,
            'current_phase' => $options['current_phase'] ?? null,
            'source_documents' => $options['source_documents'] ?? [],
        ]);

        $createdByMode = $prompt->versions()->exists() ? 'regenerated' : 'generated';
        $this->versions->saveNewVersion($prompt, $content, 'Generated', $createdByMode);

        return $prompt->fresh();
    }

    public function buildFilename(PromptTemplate $template, string $promptType): string
    {
        return $template->filename ?: $promptType.'.md';
    }

    private function buildWorkflowContext(Project $project): string
    {
        $project->loadMissing(['currentWorkflowState', 'phaseDefinitions.checklistItems', 'reviewNotes']);
        $phase = $project->phaseDefinitions->first(fn ($phase) => in_array($phase->status, ['In Progress', 'Need Review', 'Blocked'], true))
            ?: $project->phaseDefinitions->first();
        $blockers = $project->reviewNotes
            ->whereIn('status', ['open', 'in_progress'])
            ->whereIn('severity', ['critical', 'high']);
        $readiness = $this->readiness->latestOrRun($project);

        return implode("\n", [
            '# Workflow / Review Context',
            'Current workflow state: '.($project->currentWorkflowState?->name ?: 'Intake'),
            'Current phase: '.($phase?->phase_name ?: 'Not defined'),
            'Scope: '.($phase?->scope ?: '[Not defined]'),
            'Out of scope: '.($phase?->out_of_scope ?: '[Not defined]'),
            'Definition of Done: '.($phase?->definition_of_done ?: '[Not defined]'),
            'Export readiness result: '.$readiness['status'].' ('.$readiness['score'].')',
            'Known blockers before implementation:',
            $blockers->map(fn ($note) => "- [{$note->severity}] {$note->title}: {$note->content}")->implode("\n") ?: '- None',
            '',
            'Do only the current phase.',
            'Do not implement future phases.',
            'Run verification commands.',
            'Summarize changed files and test results.',
        ]);
    }
}
