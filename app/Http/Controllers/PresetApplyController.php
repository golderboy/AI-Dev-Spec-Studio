<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectPreset;
use App\Services\HealthcarePresetService;

class PresetApplyController extends Controller
{
    public function index(Project $project, HealthcarePresetService $presets)
    {
        $project->load(['intake', 'healthcarePreset']);

        return view('presets.index', [
            'project' => $project,
            'presets' => $presets->getActiveHealthcarePresets(),
        ]);
    }

    public function preview(Project $project, ProjectPreset $projectPreset, HealthcarePresetService $presets)
    {
        abort_unless($projectPreset->is_active && $projectPreset->is_healthcare, 404);

        return view('presets.preview', [
            'project' => $project->load(['intake', 'healthcarePreset']),
            'preset' => $projectPreset,
            'preview' => $presets->buildPreview($project, $projectPreset),
        ]);
    }

    public function apply(Project $project, ProjectPreset $projectPreset, HealthcarePresetService $presets)
    {
        abort_unless($projectPreset->is_active && $projectPreset->is_healthcare, 404);
        $data = request()->validate([
            'apply_mode' => ['required', 'string', 'in:append_missing,append_existing,replace_selected'],
            'confirm_apply' => ['accepted'],
        ]);

        $result = $presets->applyPreset($project, $projectPreset, $data['apply_mode']);

        return redirect()->route('presets.index', $project)
            ->with('status', 'Healthcare preset applied. Applied fields: '.count($result['applied']).', skipped fields: '.count($result['skipped']).'.');
    }
}
