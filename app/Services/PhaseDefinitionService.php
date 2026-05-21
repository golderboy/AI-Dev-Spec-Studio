<?php

namespace App\Services;

use App\Models\PhaseDefinition;
use App\Models\Project;
use Illuminate\Support\Collection;

class PhaseDefinitionService
{
    public function createDefaultPhases(Project $project): void
    {
        if ($project->phaseDefinitions()->exists()) {
            return;
        }

        $defaults = [
            ['Phase 1 - Foundation', 'Project intake and core foundation are documented.'],
            ['Phase 2 - Documents', 'Documents and quality gate are ready for review.'],
            ['Phase 3 - Prompt Factory', 'AI build prompts are generated and reviewable.'],
            ['Phase 4 - AI Assisted Builder', 'Manual/local AI workspace flow is ready.'],
            ['Phase 5 - Healthcare Preset', 'Clinical UI and healthcare safety rules are applied when relevant.'],
            ['Phase 6 - Workflow Review', 'Workflow, review notes, readiness, and export summary are ready.'],
        ];

        foreach ($defaults as $index => [$name, $dod]) {
            $phase = $project->phaseDefinitions()->create([
                'phase_name' => $name,
                'phase_order' => $index + 1,
                'description' => $dod,
                'definition_of_done' => $dod,
                'status' => $index === 0 ? 'In Progress' : 'Not Started',
            ]);

            $phase->checklistItems()->createMany([
                ['item_label' => 'Scope is clear', 'status' => 'pending'],
                ['item_label' => 'Required documents are updated', 'status' => 'pending'],
                ['item_label' => 'Verification result is recorded', 'status' => 'pending'],
            ]);
        }
    }

    public function completionPercent(PhaseDefinition $phase): int
    {
        $required = $phase->checklistItems->where('is_required', true);
        if ($required->isEmpty()) {
            return filled($phase->definition_of_done) ? 100 : 0;
        }

        $passed = $required->whereIn('status', ['passed', 'waived'])->count();

        return (int) round(($passed / max(1, $required->count())) * 100);
    }

    public function hasPassedDod(PhaseDefinition $phase): bool
    {
        $required = $phase->checklistItems->where('is_required', true);

        return filled($phase->definition_of_done)
            && $required->isNotEmpty()
            && $required->every(fn ($item) => in_array($item->status, ['passed', 'waived'], true));
    }

    public function progressSummary(Project $project): Collection
    {
        return $project->phaseDefinitions->map(fn (PhaseDefinition $phase) => [
            'phase' => $phase,
            'completion' => $this->completionPercent($phase),
            'dod_passed' => $this->hasPassedDod($phase),
        ]);
    }
}
