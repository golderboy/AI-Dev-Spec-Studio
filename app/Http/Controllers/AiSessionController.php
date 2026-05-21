<?php

namespace App\Http\Controllers;

use App\Models\AiSession;
use App\Models\Project;

class AiSessionController extends Controller
{
    public function store(Project $project)
    {
        $data = request()->validate(['title' => ['required', 'string', 'max:255'], 'mode' => ['required', 'string']]);
        $data['session_type'] = $data['mode'];
        $project->aiSessions()->create($data);

        return back()->with('status', 'สร้าง session แล้ว');
    }

    public function update(Project $project, AiSession $aiSession)
    {
        abort_unless($aiSession->project_id === $project->id, 404);
        $aiSession->update(request()->validate(['title' => ['required', 'string', 'max:255']]));

        return back()->with('status', 'อัปเดต session แล้ว');
    }

    public function archive(Project $project, AiSession $aiSession)
    {
        abort_unless($aiSession->project_id === $project->id, 404);
        $aiSession->update(['status' => 'archived', 'archived_at' => now()]);

        return back()->with('status', 'archive session แล้ว');
    }
}
