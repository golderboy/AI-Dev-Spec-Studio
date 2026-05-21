<?php

namespace App\Services;

use App\Models\AiProvider;
use App\Models\AiRun;
use App\Models\AiSession;
use App\Models\Project;

class AiRunLoggerService
{
    public function logPending(Project $project, ?AiSession $session, ?AiProvider $provider, string $mode, string $prompt, array $maskResult, string $model = 'manual'): AiRun
    {
        return AiRun::create([
            'project_id' => $project->id,
            'ai_session_id' => $session?->id,
            'ai_provider_id' => $provider?->id,
            'mode' => $mode,
            'model' => $provider?->default_model ?: $model,
            'status' => 'pending',
            'prompt_preview' => $prompt,
            'input_prompt' => $prompt,
            'masked_prompt' => $maskResult['masked_text'],
            'sensitive_findings' => $maskResult['findings'],
            'sent_at' => now(),
        ]);
    }

    public function logSuccess(AiRun $run, string $response, int $durationMs): void
    {
        $run->update(['status' => 'success', 'response_content' => $response, 'output_response' => $response, 'duration_ms' => $durationMs, 'completed_at' => now()]);
    }

    public function logError(AiRun $run, string $message): void
    {
        $run->update(['status' => 'error', 'error_message' => $message, 'completed_at' => now()]);
    }
}
