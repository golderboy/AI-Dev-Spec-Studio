<?php

namespace App\Services;

use App\Models\GeneratedPrompt;
use App\Models\PromptVersion;

class PromptVersionService
{
    public function saveNewVersion(GeneratedPrompt $prompt, string $content, string $status, string $createdByMode): PromptVersion
    {
        $prompt->update([
            'content' => $content,
            'status' => $status,
            'generated_at' => now(),
        ]);

        return PromptVersion::create([
            'generated_prompt_id' => $prompt->id,
            'project_id' => $prompt->project_id,
            'version_number' => $this->getNextVersionNumber($prompt),
            'content' => $content,
            'status' => $status,
            'created_by_mode' => $createdByMode,
        ]);
    }

    public function restoreVersion(GeneratedPrompt $prompt, PromptVersion $version): PromptVersion
    {
        return $this->saveNewVersion($prompt, $version->content, 'Restored', 'restored');
    }

    public function getNextVersionNumber(GeneratedPrompt $prompt): int
    {
        return ((int) $prompt->versions()->max('version_number')) + 1;
    }
}
