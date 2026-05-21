<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\GeneratedPrompt;
use App\Models\PhaseDefinition;
use App\Models\Project;
use App\Models\ReviewNote;
use Illuminate\Http\Request;

class ReviewNoteController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $query = $project->reviewNotes();
        foreach (['status', 'severity', 'source_type', 'reviewable_type'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, (string) $request->string($filter));
            }
        }

        return view('reviews.index', [
            'project' => $project,
            'notes' => $query->paginate(20)->withQueryString(),
            'statuses' => ReviewNote::STATUSES,
            'severities' => ReviewNote::SEVERITIES,
            'sourceTypes' => ReviewNote::SOURCE_TYPES,
            'documents' => $project->documents()->orderBy('filename')->get(),
            'prompts' => $project->generatedPrompts()->orderBy('filename')->get(),
            'phases' => $project->phaseDefinitions()->orderBy('phase_order')->get(),
        ]);
    }

    public function store(Request $request, Project $project)
    {
        $data = $this->validateNote($request);
        [$type, $id] = $this->normalizeReviewable($project, $data['reviewable_target'] ?? null);
        unset($data['reviewable_target']);
        $data['reviewable_type'] = $type;
        $data['reviewable_id'] = $id;
        $project->reviewNotes()->create($data);

        return back()->with('status', 'เพิ่ม review note แล้ว');
    }

    public function update(Request $request, Project $project, ReviewNote $reviewNote)
    {
        $this->authorizeNote($project, $reviewNote);
        $data = $this->validateNote($request);
        [$type, $id] = $this->normalizeReviewable($project, $data['reviewable_target'] ?? null);
        unset($data['reviewable_target']);
        $data['reviewable_type'] = $type;
        $data['reviewable_id'] = $id;
        $reviewNote->update($data);

        return back()->with('status', 'อัปเดต review note แล้ว');
    }

    public function updateStatus(Request $request, Project $project, ReviewNote $reviewNote)
    {
        $this->authorizeNote($project, $reviewNote);
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', ReviewNote::STATUSES)]]);
        $reviewNote->update($data);

        return back()->with('status', 'อัปเดตสถานะ review note แล้ว');
    }

    private function validateNote(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:'.implode(',', ReviewNote::STATUSES)],
            'severity' => ['required', 'in:'.implode(',', ReviewNote::SEVERITIES)],
            'source_type' => ['required', 'in:'.implode(',', ReviewNote::SOURCE_TYPES)],
            'reviewable_target' => ['nullable', 'string'],
        ]);
    }

    private function normalizeReviewable(Project $project, ?string $target): array
    {
        if (! $target || ! str_contains($target, ':')) {
            return [null, null];
        }

        [$kind, $id] = explode(':', $target, 2);
        $map = [
            'phase' => PhaseDefinition::class,
            'document' => Document::class,
            'prompt' => GeneratedPrompt::class,
        ];

        abort_unless(isset($map[$kind]), 422);
        $model = $map[$kind]::findOrFail((int) $id);
        abort_unless($model->project_id === $project->id, 404);

        return [$map[$kind], $model->id];
    }

    private function authorizeNote(Project $project, ReviewNote $reviewNote): void
    {
        abort_unless($reviewNote->project_id === $project->id, 404);
    }
}
