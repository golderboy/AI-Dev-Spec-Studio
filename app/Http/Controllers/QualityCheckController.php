<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\QualityCheckService;

class QualityCheckController extends Controller
{
    public function show(Project $project, QualityCheckService $quality)
    {
        $result = $project->qualityChecks()->exists()
            ? $this->fromStoredChecks($project)
            : $quality->run($project);

        return view('quality.show', [
            'project' => $project,
            'checks' => $result['checks'],
            'missing' => $result['missing'],
            'score' => $result['score'],
        ]);
    }

    public function run(Project $project, QualityCheckService $quality)
    {
        $quality->run($project);

        return redirect()->route('quality.show', $project)->with('status', 'Run quality check เรียบร้อยแล้ว');
    }

    private function fromStoredChecks(Project $project): array
    {
        $checks = $project->qualityChecks()->orderBy('id')->get()->map(fn ($check) => [
            'checklist_key' => $check->checklist_key,
            'checklist_label' => $check->checklist_label,
            'status' => $check->status,
            'severity' => $check->severity,
            'message' => $check->message,
        ]);

        return [
            'checks' => $checks->all(),
            'missing' => $checks->reject(fn (array $check) => $check['status'] === 'pass')->values()->all(),
            'score' => $checks->isEmpty() ? 0 : (int) round(($checks->where('status', 'pass')->count() / $checks->count()) * 100),
        ];
    }
}
