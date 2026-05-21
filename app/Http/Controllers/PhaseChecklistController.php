<?php

namespace App\Http\Controllers;

use App\Models\PhaseChecklistItem;
use App\Models\PhaseDefinition;
use App\Models\Project;
use Illuminate\Http\Request;

class PhaseChecklistController extends Controller
{
    public function store(Request $request, Project $project, PhaseDefinition $phaseDefinition)
    {
        $this->authorizePhase($project, $phaseDefinition);
        $phaseDefinition->checklistItems()->create($this->validateItem($request));

        return back()->with('status', 'เพิ่ม DoD checklist แล้ว');
    }

    public function update(Request $request, Project $project, PhaseDefinition $phaseDefinition, PhaseChecklistItem $phaseChecklistItem)
    {
        $this->authorizePhase($project, $phaseDefinition);
        abort_unless($phaseChecklistItem->phase_definition_id === $phaseDefinition->id, 404);

        $data = $this->validateItem($request);
        $data['checked_at'] = in_array($data['status'], ['passed', 'failed', 'waived'], true) ? now() : null;
        $phaseChecklistItem->update($data);

        return back()->with('status', 'อัปเดต DoD checklist แล้ว');
    }

    private function validateItem(Request $request): array
    {
        return $request->validate([
            'item_label' => ['required', 'string', 'max:255'],
            'is_required' => ['sometimes', 'boolean'],
            'status' => ['required', 'in:'.implode(',', PhaseChecklistItem::STATUSES)],
            'evidence_note' => ['nullable', 'string'],
        ]) + ['is_required' => false];
    }

    private function authorizePhase(Project $project, PhaseDefinition $phaseDefinition): void
    {
        abort_unless($phaseDefinition->project_id === $project->id, 404);
    }
}
