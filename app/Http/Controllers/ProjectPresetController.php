<?php

namespace App\Http\Controllers;

use App\Models\ProjectPreset;

class ProjectPresetController extends Controller
{
    public function index()
    {
        return view('project_presets.index', [
            'presets' => ProjectPreset::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function show(ProjectPreset $projectPreset)
    {
        return view('project_presets.show', ['preset' => $projectPreset]);
    }
}
