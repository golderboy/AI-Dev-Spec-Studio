<?php

namespace App\Http\Controllers;

use App\Http\Requests\AiWorkspaceRequest;
use App\Models\AiProvider;
use App\Models\AiSession;
use App\Models\Project;
use App\Services\AiPromptBuilderService;
use App\Services\AiProviderService;
use App\Services\AiRunLoggerService;
use App\Services\SensitiveDataMaskerService;
use Illuminate\Support\Str;
use Throwable;

class AiWorkspaceController extends Controller
{
    public function index(Project $project)
    {
        $project->load(['documents', 'generatedPrompts', 'aiSessions.messages', 'aiRuns', 'aiMessages']);

        return view('ai.workspace', [
            'project' => $project,
            'localProviders' => AiProvider::where('is_active', true)->whereIn('provider_type', ['ollama_native', 'openai_compatible_local'])->orderBy('provider_name')->get(),
            'modes' => ['interview', 'critic', 'blueprint', 'generate', 'rewrite'],
            'contextDefaults' => ['project_brief', 'intake', 'requirements'],
        ]);
    }

    public function preview(AiWorkspaceRequest $request, Project $project, AiPromptBuilderService $builder, SensitiveDataMaskerService $masker)
    {
        $prompt = $builder->build($project, $request->validated('mode'), $request->validated('context_options') ?? [], $request->validated('user_message'));
        $mask = $masker->detectAndMask($prompt);

        return back()->withInput()->with('ai_preview', $prompt)->with('mask_result', $mask);
    }

    public function storeManualResponse(AiWorkspaceRequest $request, Project $project, AiRunLoggerService $logger, SensitiveDataMaskerService $masker)
    {
        $prompt = $request->validated('prompt_preview');
        $response = $request->validated('manual_response');
        $mode = $request->validated('mode');
        $mask = $request->boolean('auto_mask', true)
            ? $masker->detectAndMask($prompt)
            : ['masked_text' => $prompt, 'findings' => $masker->detect($prompt), 'has_sensitive_data' => false];

        $session = $this->session($project, $request->validated('ai_session_id'), $mode, $request->validated('context_options') ?? []);
        $run = $logger->logPending($project, $session, null, $mode, $prompt, $mask, 'manual');

        $project->aiMessages()->create([
            'ai_session_id' => $session->id,
            'role' => 'user',
            'mode' => $mode,
            'content' => $mask['masked_text'],
            'metadata' => ['findings' => $mask['findings'], 'source' => 'manual_prompt'],
        ]);

        $logger->logSuccess($run, $response, 0);

        $project->aiMessages()->create([
            'ai_session_id' => $session->id,
            'role' => 'assistant',
            'mode' => $mode,
            'content' => $response,
            'metadata' => ['ai_run_id' => $run->id, 'source' => 'manual_paste'],
        ]);

        return redirect()->route('ai.workspace', $project)->with('status', 'Manual AI response saved as draft.');
    }

    public function sendLocal(AiWorkspaceRequest $request, Project $project, AiProviderService $providerService, AiRunLoggerService $logger, SensitiveDataMaskerService $masker)
    {
        $provider = AiProvider::whereIn('provider_type', ['ollama_native', 'openai_compatible_local'])->findOrFail($request->validated('ai_provider_id'));
        $prompt = $request->validated('prompt_preview');
        $mode = $request->validated('mode');
        $mask = $request->boolean('auto_mask', true)
            ? $masker->detectAndMask($prompt)
            : ['masked_text' => $prompt, 'findings' => $masker->detect($prompt), 'has_sensitive_data' => false];

        $session = $this->session($project, $request->validated('ai_session_id'), $mode, $request->validated('context_options') ?? []);
        $run = $logger->logPending($project, $session, $provider, $mode, $prompt, $mask);
        $started = microtime(true);

        $project->aiMessages()->create([
            'ai_session_id' => $session->id,
            'role' => 'user',
            'mode' => $mode,
            'content' => $mask['masked_text'],
            'metadata' => ['findings' => $mask['findings'], 'source' => 'local_prompt', 'provider_id' => $provider->id],
        ]);

        try {
            $response = $providerService->sendLocal($provider, $mask['masked_text']);
        } catch (Throwable $e) {
            $logger->logError($run, $this->safeError($e->getMessage()));

            return redirect()->route('ai.workspace', $project)->withErrors(['ai' => $this->safeError($e->getMessage())]);
        }

        $logger->logSuccess($run, $response, (int) ((microtime(true) - $started) * 1000));

        $project->aiMessages()->create([
            'ai_session_id' => $session->id,
            'role' => 'assistant',
            'mode' => $mode,
            'content' => $response,
            'metadata' => ['ai_run_id' => $run->id, 'source' => 'local_provider', 'provider_id' => $provider->id],
        ]);

        return redirect()->route('ai.workspace', $project)->with('status', 'Local AI response saved as draft.');
    }

    private function session(Project $project, ?int $sessionId, string $mode, array $context): AiSession
    {
        if ($sessionId) {
            $session = AiSession::where('project_id', $project->id)->find($sessionId);
            if ($session) {
                return $session;
            }
        }

        return $project->aiSessions()->create([
            'title' => Str::headline($mode).' Manual Session '.now()->format('Y-m-d H:i'),
            'session_type' => $mode,
            'mode' => $mode,
            'context_options' => $context,
        ]);
    }

    private function safeError(string $message): string
    {
        return Str::limit(preg_replace('/Bearer\s+[A-Za-z0-9._\-]+/', 'Bearer [hidden]', $message), 240);
    }
}
