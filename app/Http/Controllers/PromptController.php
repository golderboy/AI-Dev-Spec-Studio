<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeneratePromptRequest;
use App\Http\Requests\UpdatePromptRequest;
use App\Models\AiProfile;
use App\Models\GeneratedPrompt;
use App\Models\Project;
use App\Models\PromptTemplate;
use App\Services\PromptGeneratorService;
use App\Services\PromptProfileService;
use App\Services\PromptVersionService;
use App\Services\ReviewNoteService;
use Illuminate\Support\Facades\Response;

class PromptController extends Controller
{
    public function index(Project $project, PromptProfileService $profiles)
    {
        $project->load(['intake', 'generatedPrompts.versions', 'qualityChecks']);

        return view('prompts.index', [
            'project' => $project,
            'prompts' => $project->generatedPrompts()->with('aiProfile', 'versions')->orderBy('filename')->get(),
            'templates' => PromptTemplate::where('is_active', true)->orderBy('prompt_type')->get(),
            'profiles' => $profiles->getActiveProfiles(),
            'qualityScore' => $project->qualityChecks()->exists()
                ? (int) round(($project->qualityChecks()->where('status', 'pass')->count() / max(1, $project->qualityChecks()->count())) * 100)
                : null,
        ]);
    }

    public function generate(GeneratePromptRequest $request, Project $project, PromptGeneratorService $generator)
    {
        $profile = AiProfile::findOrFail($request->validated('ai_profile_id'));
        $prompt = $generator->generate($project, $request->validated('prompt_type'), $profile, [
            'current_phase' => $request->validated('current_phase'),
            'source_documents' => $request->validated('source_documents') ?? [],
        ]);

        return redirect()->route('prompts.show', [$project, $prompt])->with('status', 'Generate prompt และสร้าง version ใหม่เรียบร้อยแล้ว');
    }

    public function show(Project $project, GeneratedPrompt $generatedPrompt, ReviewNoteService $reviewNotes)
    {
        $this->authorizePrompt($project, $generatedPrompt);

        return view('prompts.show', [
            'project' => $project,
            'prompt' => $generatedPrompt,
            'reviewNotes' => $reviewNotes->forReviewable($project, $generatedPrompt),
        ]);
    }

    public function edit(Project $project, GeneratedPrompt $generatedPrompt)
    {
        $this->authorizePrompt($project, $generatedPrompt);

        return view('prompts.edit', [
            'project' => $project,
            'prompt' => $generatedPrompt,
            'statuses' => GeneratedPrompt::STATUSES,
        ]);
    }

    public function update(UpdatePromptRequest $request, Project $project, GeneratedPrompt $generatedPrompt, PromptVersionService $versions)
    {
        $this->authorizePrompt($project, $generatedPrompt);
        $versions->saveNewVersion($generatedPrompt, $request->validated('content'), $request->validated('status') ?: 'Edited', 'manual_edit');

        return redirect()->route('prompts.show', [$project, $generatedPrompt])->with('status', 'บันทึก prompt เป็น version ใหม่แล้ว');
    }

    public function updateStatus(Project $project, GeneratedPrompt $generatedPrompt)
    {
        $this->authorizePrompt($project, $generatedPrompt);
        $data = request()->validate(['status' => ['required', 'string', 'in:Draft,Need Review,Ready,Archived']]);
        $generatedPrompt->update($data);

        $openRisk = $generatedPrompt->reviewNotes()
            ->whereIn('status', ['open', 'in_progress'])
            ->whereIn('severity', ['critical', 'high'])
            ->exists();
        $message = 'อัปเดตสถานะ prompt แล้ว';
        if ($generatedPrompt->status === 'Ready' && $openRisk) {
            $message .= ' แต่ยังมี review note ระดับ critical/high เปิดอยู่';
        }

        return back()->with('status', $message);
    }

    public function download(Project $project, GeneratedPrompt $generatedPrompt)
    {
        $this->authorizePrompt($project, $generatedPrompt);

        return Response::make($generatedPrompt->content, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$generatedPrompt->filename.'"',
        ]);
    }

    private function authorizePrompt(Project $project, GeneratedPrompt $prompt): void
    {
        abort_unless($prompt->project_id === $project->id, 404);
    }
}
