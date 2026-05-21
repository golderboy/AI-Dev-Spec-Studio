<?php

namespace App\Http\Controllers;

use App\Models\PhaseDefinition;
use App\Models\Project;
use App\Services\PhaseDefinitionService;
use Illuminate\Http\Request;

class ProjectPhaseController extends Controller
{
    public function index(Project $project, PhaseDefinitionService $service)
    {
        $service->createDefaultPhases($project);
        $project->load('phaseDefinitions.checklistItems');

        return view('phases.index', [
            'project' => $project,
            'phaseSummary' => $service->progressSummary($project),
        ]);
    }

    public function create(Project $project)
    {
        return view('phases.create', ['project' => $project, 'statuses' => PhaseDefinition::STATUSES]);
    }

    public function store(Request $request, Project $project)
    {
        $phase = $project->phaseDefinitions()->create($this->validatePhase($request));

        return redirect()->route('phases.edit', [$project, $phase])->with('status', 'สร้าง phase แล้ว');
    }

    public function edit(Project $project, PhaseDefinition $phaseDefinition)
    {
        $this->authorizePhase($project, $phaseDefinition);
        $phaseDefinition->load('checklistItems');

        return view('phases.edit', ['project' => $project, 'phase' => $phaseDefinition, 'statuses' => PhaseDefinition::STATUSES]);
    }

    public function update(Request $request, Project $project, PhaseDefinition $phaseDefinition)
    {
        $this->authorizePhase($project, $phaseDefinition);
        $phaseDefinition->update($this->validatePhase($request));

        return back()->with('status', 'บันทึก phase แล้ว');
    }

    public function updateStatus(Request $request, Project $project, PhaseDefinition $phaseDefinition)
    {
        $this->authorizePhase($project, $phaseDefinition);
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', PhaseDefinition::STATUSES)]]);
        $data['started_at'] = $data['status'] === 'In Progress' && ! $phaseDefinition->started_at ? now() : $phaseDefinition->started_at;
        $data['completed_at'] = $data['status'] === 'Passed' ? now() : null;
        $phaseDefinition->update($data);

        return back()->with('status', 'อัปเดตสถานะ phase แล้ว');
    }

    private function validatePhase(Request $request): array
    {
        return $request->validate([
            'phase_name' => ['required', 'string', 'max:255'],
            'phase_order' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'scope' => ['nullable', 'string'],
            'out_of_scope' => ['nullable', 'string'],
            'definition_of_done' => ['nullable', 'string'],
            'status' => ['required', 'in:'.implode(',', PhaseDefinition::STATUSES)],
        ]);
    }

    private function authorizePhase(Project $project, PhaseDefinition $phaseDefinition): void
    {
        abort_unless($phaseDefinition->project_id === $project->id, 404);
    }
}
