<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectWorkflowHistory;
use App\Models\WorkflowState;
use Illuminate\Support\Collection;

class WorkflowService
{
    public function states(): Collection
    {
        return WorkflowState::orderBy('sort_order')->get();
    }

    public function currentState(Project $project): ?WorkflowState
    {
        return $project->currentWorkflowState ?: WorkflowState::orderBy('sort_order')->first();
    }

    public function updateState(Project $project, WorkflowState $state, ?string $note = null): ProjectWorkflowHistory
    {
        $fromState = $project->currentWorkflowState;
        $project->update(['current_workflow_state_id' => $state->id]);

        return ProjectWorkflowHistory::create([
            'project_id' => $project->id,
            'from_workflow_state_id' => $fromState?->id,
            'to_workflow_state_id' => $state->id,
            'note' => $note,
            'changed_at' => now(),
        ]);
    }
}
