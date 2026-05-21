<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ExportReadinessService;

class ExportReadinessController extends Controller
{
    public function show(Project $project, ExportReadinessService $readiness)
    {
        return view('export_readiness.show', [
            'project' => $project,
            'result' => $readiness->latestOrRun($project),
        ]);
    }

    public function run(Project $project, ExportReadinessService $readiness)
    {
        $result = $readiness->run($project);

        return redirect()->route('export-readiness.show', $project)
            ->with('status', "ตรวจ Export Readiness แล้ว: {$result['status']} ({$result['score']})");
    }
}
