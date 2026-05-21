<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIntakeRequest;
use App\Models\Project;
use App\Models\ProjectIntake;

class IntakeController extends Controller
{
    public function edit(Project $project)
    {
        return view('intake.edit', [
            'project' => $project->load('intake'),
            'intake' => $project->intake ?: new ProjectIntake([
                'read_write_mode' => 'Read Only',
                'target_ai_tools' => ['Codex', 'GPT'],
                'export_documents' => ProjectIntake::EXPORT_DOCUMENTS,
            ]),
            'readWriteModes' => ProjectIntake::READ_WRITE_MODES,
            'targetAiTools' => ProjectIntake::TARGET_AI_TOOLS,
            'exportDocuments' => ProjectIntake::EXPORT_DOCUMENTS,
        ]);
    }

    public function update(StoreIntakeRequest $request, Project $project)
    {
        $project->intake()->updateOrCreate(
            ['project_id' => $project->id],
            $request->validated()
        );

        return redirect()->route('projects.show', $project)->with('status', 'บันทึก intake เรียบร้อยแล้ว');
    }
}
