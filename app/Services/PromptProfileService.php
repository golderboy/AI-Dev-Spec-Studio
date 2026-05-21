<?php

namespace App\Services;

use App\Models\AiProfile;

class PromptProfileService
{
    public function getActiveProfiles()
    {
        return AiProfile::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function getDefaultProfileForPromptType(string $promptType): ?AiProfile
    {
        $slug = match ($promptType) {
            'GPT_ANALYSIS_PROMPT' => 'gpt',
            'CODEX_BUILD_PROMPT', 'CODEX_REVIEW_PROMPT' => 'codex',
            'BMS_AI_SHORT_PROMPT' => 'bms-ai',
            'FIGMA_UI_PROMPT' => 'figma-ai',
            default => 'general-ai-dev',
        };

        return AiProfile::where('slug', $slug)->first();
    }
}
