<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectNote;

class ProjectNoteController extends Controller
{
    public function index(Project $project)
    {
        return view('notes.index', ['project' => $project, 'notes' => $project->notes()->latest()->get()]);
    }

    public function show(Project $project, ProjectNote $projectNote)
    {
        abort_unless($projectNote->project_id === $project->id, 404);

        return view('notes.show', ['project' => $project, 'note' => $projectNote]);
    }
}
