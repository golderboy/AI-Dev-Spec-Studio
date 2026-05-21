<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentVersion;

class DocumentVersionService
{
    public function createInitialVersion(Document $document): DocumentVersion
    {
        return $this->saveNewVersion($document, $document->content, $document->status ?: 'Generated', 'generated');
    }

    public function saveNewVersion(Document $document, string $content, string $status, string $createdByMode): DocumentVersion
    {
        $document->update([
            'content' => $content,
            'status' => $status,
            'generated_at' => now(),
        ]);

        return DocumentVersion::create([
            'document_id' => $document->id,
            'project_id' => $document->project_id,
            'version_number' => $this->getNextVersionNumber($document),
            'content' => $content,
            'status' => $status,
            'created_by_mode' => $createdByMode,
        ]);
    }

    public function restoreVersion(Document $document, DocumentVersion $version): DocumentVersion
    {
        return $this->saveNewVersion($document, $version->content, 'Restored', 'restored');
    }

    public function getNextVersionNumber(Document $document): int
    {
        return ((int) $document->versions()->max('version_number')) + 1;
    }
}
