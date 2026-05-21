<?php

namespace App\Http\Controllers;

use App\Models\GeneratedPrompt;
use App\Models\Project;
use App\Models\PromptVersion;
use App\Services\PromptVersionService;

class PromptVersionController extends Controller
{
    public function index(Project $project, GeneratedPrompt $generatedPrompt)
    {
        $this->authorizePrompt($project, $generatedPrompt);

        return view('prompts.versions.index', [
            'project' => $project,
            'prompt' => $generatedPrompt,
            'versions' => $generatedPrompt->versions()->latest('version_number')->get(),
        ]);
    }

    public function show(Project $project, GeneratedPrompt $generatedPrompt, PromptVersion $version)
    {
        $this->authorizeVersion($project, $generatedPrompt, $version);

        return view('prompts.versions.show', compact('project', 'generatedPrompt', 'version'));
    }

    public function restore(Project $project, GeneratedPrompt $generatedPrompt, PromptVersion $version, PromptVersionService $versions)
    {
        $this->authorizeVersion($project, $generatedPrompt, $version);
        request()->validate(['confirm_restore' => ['accepted']]);
        $versions->restoreVersion($generatedPrompt, $version);

        return redirect()->route('prompts.versions.index', [$project, $generatedPrompt])->with('status', 'Restore prompt แล้วและสร้าง version ใหม่เรียบร้อย');
    }

    private function authorizePrompt(Project $project, GeneratedPrompt $prompt): void
    {
        abort_unless($prompt->project_id === $project->id, 404);
    }

    private function authorizeVersion(Project $project, GeneratedPrompt $prompt, PromptVersion $version): void
    {
        $this->authorizePrompt($project, $prompt);
        abort_unless($version->generated_prompt_id === $prompt->id && $version->project_id === $project->id, 404);
    }
}
