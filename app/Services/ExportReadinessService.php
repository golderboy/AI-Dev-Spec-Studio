<?php

namespace App\Services;

use App\Models\Project;

class ExportReadinessService
{
    public function __construct(private readonly PhaseDefinitionService $phases) {}

    public function run(Project $project): array
    {
        $project->load([
            'intake',
            'documents',
            'generatedPrompts',
            'qualityChecks',
            'phaseDefinitions.checklistItems',
            'reviewNotes',
            'healthcarePreset',
        ]);

        $items = [
            $this->checkProjectIntake($project),
            $this->checkQualityGate($project),
            $this->checkRequiredDocument($project, 'REQUIREMENTS.md', true),
            $this->checkRequiredDocument($project, 'DESIGN.md'),
            $this->checkRequiredDocument($project, 'SKILL.md'),
            $this->checkCodexPrompt($project),
            $this->checkCurrentPhaseDod($project),
            $this->checkOpenCriticalReviews($project),
            $this->checkHealthcarePreset($project),
        ];

        $score = $this->calculateScore($items);
        $status = $this->statusFor($score, $items);

        $project->exportReadinessChecks()->create([
            'status' => $status,
            'score' => $score,
            'items_json' => $items,
            'checked_at' => now(),
        ]);

        return compact('status', 'score', 'items');
    }

    public function latestOrRun(Project $project): array
    {
        $latest = $project->latestExportReadiness;
        if ($latest) {
            return [
                'status' => $latest->status,
                'score' => $latest->score,
                'items' => $latest->items_json,
            ];
        }

        return $this->run($project);
    }

    public function toMarkdown(array $result): string
    {
        $lines = [
            '# Export Readiness',
            '',
            'Status: '.strtoupper($result['status']),
            'Score: '.$result['score'],
            '',
            '## Checklist',
        ];

        foreach ($result['items'] as $item) {
            $lines[] = "- {$item['status']} [{$item['severity']}] {$item['key']}: {$item['message']}";
        }

        return implode("\n", $lines)."\n";
    }

    private function checkProjectIntake(Project $project): array
    {
        $intake = $project->intake;
        $hasGoal = filled($project->summary) || filled($intake?->project_goal);
        $hasSource = filled($intake?->data_source) || filled($intake?->primary_users);

        return $this->item('project_intake', $hasGoal && $hasSource ? 'pass' : 'fail', $hasGoal && $hasSource
            ? 'Project intake has goal and source context.'
            : 'Project goal or source context is missing.', 'critical');
    }

    private function checkQualityGate(Project $project): array
    {
        $criticalFail = $project->qualityChecks->first(fn ($check) => $check->status === 'fail' && $check->severity === 'critical');

        if ($criticalFail) {
            return $this->item('quality_gate', 'fail', 'Quality Gate has critical fail: '.$criticalFail->message, 'critical');
        }

        if ($project->qualityChecks->isEmpty()) {
            return $this->item('quality_gate', 'warning', 'Quality Gate has not been run.', 'warning');
        }

        return $this->item('quality_gate', 'pass', 'No critical Quality Gate failure found.');
    }

    private function checkRequiredDocument(Project $project, string $filename, bool $allowNeedReview = false): array
    {
        $document = $project->documents->firstWhere('filename', $filename);
        if (! $document || blank($document->content)) {
            return $this->item(strtolower(str_replace('.md', '', $filename)), 'fail', "{$filename} is missing or empty.", 'critical');
        }

        $ready = $document->status === 'Ready' || ($allowNeedReview && $document->status === 'Need Review');

        return $this->item(strtolower(str_replace('.md', '', $filename)), $ready ? 'pass' : 'warning', "{$filename} status is {$document->status}.", $ready ? 'info' : 'warning');
    }

    private function checkCodexPrompt(Project $project): array
    {
        $prompt = $project->generatedPrompts->first(fn ($prompt) => str_contains(strtoupper($prompt->filename), 'CODEX') || str_contains(strtoupper($prompt->prompt_type), 'CODEX'));
        if (! $prompt) {
            return $this->item('codex_prompt', 'fail', 'Codex prompt is missing.', 'critical');
        }

        $content = strtolower($prompt->content);
        $needles = ['current phase', 'scope', 'out of scope', 'verification', 'final response'];
        $missing = array_filter($needles, fn ($needle) => ! str_contains($content, $needle));

        return $this->item('codex_prompt', empty($missing) ? 'pass' : 'warning', empty($missing)
            ? 'Codex prompt includes phase, scope, out-of-scope, verification, and final response context.'
            : 'Codex prompt is missing: '.implode(', ', $missing), empty($missing) ? 'info' : 'warning');
    }

    private function checkCurrentPhaseDod(Project $project): array
    {
        $phase = $project->phaseDefinitions->first(fn ($phase) => in_array($phase->status, ['In Progress', 'Need Review', 'Blocked'], true))
            ?: $project->phaseDefinitions->first();

        if (! $phase) {
            return $this->item('current_phase_dod', 'fail', 'Current phase and Definition of Done are missing.', 'critical');
        }

        return $this->item('current_phase_dod', $this->phases->hasPassedDod($phase) ? 'pass' : 'warning', $this->phases->hasPassedDod($phase)
            ? "Current phase {$phase->phase_name} passed DoD."
            : "Current phase {$phase->phase_name} has incomplete DoD.", 'warning');
    }

    private function checkOpenCriticalReviews(Project $project): array
    {
        $count = $project->reviewNotes
            ->whereIn('status', ['open', 'in_progress'])
            ->whereIn('severity', ['critical'])
            ->count();

        return $this->item('open_critical_reviews', $count === 0 ? 'pass' : 'fail', $count === 0
            ? 'No open critical review notes.'
            : "{$count} open critical review note(s) found.", 'critical');
    }

    private function checkHealthcarePreset(Project $project): array
    {
        if (! str_contains($project->type, 'HOSxP') && ! $project->healthcare_preset_id) {
            return $this->item('healthcare_preset', 'pass', 'Healthcare preset is not required for this project.');
        }

        return $this->item('healthcare_preset', $project->healthcare_preset_id ? 'pass' : 'warning', $project->healthcare_preset_id
            ? 'Healthcare preset is applied.'
            : 'Healthcare preset is not applied for a healthcare/HOSxP project.', 'warning');
    }

    private function item(string $key, string $status, string $message, string $severity = 'info'): array
    {
        return compact('key', 'status', 'message', 'severity');
    }

    private function calculateScore(array $items): int
    {
        $score = collect($items)->sum(fn ($item) => match ($item['status']) {
            'pass' => 1,
            'warning' => 0.5,
            default => 0,
        });

        return (int) round(($score / max(1, count($items))) * 100);
    }

    private function statusFor(int $score, array $items): string
    {
        $hasCriticalFail = collect($items)->contains(fn ($item) => $item['status'] === 'fail' && $item['severity'] === 'critical');

        return match (true) {
            $hasCriticalFail || $score < 60 => 'blocked',
            $score >= 90 => 'ready',
            default => 'warning',
        };
    }
}
