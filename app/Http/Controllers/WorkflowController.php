<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkflowState;
use App\Services\ExportReadinessService;
use App\Services\PhaseDefinitionService;
use App\Services\WorkflowService;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    public function show(Project $project, WorkflowService $workflow, PhaseDefinitionService $phases, ExportReadinessService $readiness)
    {
        $phases->createDefaultPhases($project);
        $project->load([
            'currentWorkflowState',
            'workflowHistories.fromState',
            'workflowHistories.toState',
            'phaseDefinitions.checklistItems',
            'documents',
            'generatedPrompts',
            'reviewNotes',
            'latestExportReadiness',
            'qualityChecks',
        ]);

        return view('workflow.show', [
            'project' => $project,
            'states' => $workflow->states(),
            'currentState' => $workflow->currentState($project),
            'phaseSummary' => $phases->progressSummary($project),
            'readiness' => $readiness->latestOrRun($project),
        ]);
    }

    public function updateState(Request $request, Project $project, WorkflowService $workflow, ExportReadinessService $readiness)
    {
        $data = $request->validate([
            'workflow_state_id' => ['required', 'exists:workflow_states,id'],
            'note' => ['nullable', 'string'],
        ]);

        $state = WorkflowState::findOrFail($data['workflow_state_id']);
        $workflow->updateState($project, $state, $data['note'] ?? null);
        $result = $readiness->latestOrRun($project->fresh());
        $message = "เปลี่ยน Workflow เป็น {$state->name} แล้ว";

        if (in_array($state->name, ['Prompt Ready', 'Exported', 'In Development', 'Done'], true) && $result['status'] !== 'ready') {
            $message .= " แต่ Export Readiness ยังเป็น {$result['status']} ({$result['score']})";
        }

        return back()->with('status', $message);
    }
}
