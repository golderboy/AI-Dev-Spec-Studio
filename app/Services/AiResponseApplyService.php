<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Project;
use App\Models\ProjectNote;

class AiResponseApplyService
{
    public function __construct(private readonly DocumentVersionService $versions) {}

    public function saveAsProjectNote(Project $project, string $content, ?string $title = null, ?string $sourceType = null, ?int $sourceId = null): ProjectNote
    {
        return $project->notes()->create([
            'title' => $title ?: 'AI Response Note',
            'content' => $content,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'ai_message_id' => $sourceType === 'ai_message' ? $sourceId : null,
        ]);
    }

    public function saveAsNewDocumentDraft(Project $project, string $content, ?string $title = null): Document
    {
        $filename = 'AI_DRAFT_'.now()->format('Ymd_His').'.md';
        $document = $project->documents()->create(['type' => 'AI_DRAFT', 'filename' => $filename, 'title' => $title ?: 'AI Draft', 'content' => $content, 'status' => 'Draft', 'generated_at' => now()]);
        $this->versions->saveNewVersion($document, $content, 'Draft', 'ai_draft');

        return $document;
    }

    public function appendToDocument(Document $document, string $content): Document
    {
        $newContent = rtrim($document->content)."\n\n## AI Draft Append ".now()->toDateTimeString()."\n".$content;
        $this->versions->saveNewVersion($document, $newContent, 'Edited', 'ai_append');

        return $document->fresh();
    }
}
