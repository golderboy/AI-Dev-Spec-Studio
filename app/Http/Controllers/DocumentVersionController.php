<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentVersion;
use App\Models\Project;
use App\Services\DocumentVersionService;

class DocumentVersionController extends Controller
{
    public function index(Project $project, Document $document)
    {
        $this->authorizeDocument($project, $document);

        return view('documents.versions.index', [
            'project' => $project,
            'document' => $document,
            'versions' => $document->versions()->latest('version_number')->get(),
        ]);
    }

    public function show(Project $project, Document $document, DocumentVersion $version)
    {
        $this->authorizeVersion($project, $document, $version);

        return view('documents.versions.show', compact('project', 'document', 'version'));
    }

    public function restore(Project $project, Document $document, DocumentVersion $version, DocumentVersionService $versions)
    {
        $this->authorizeVersion($project, $document, $version);

        request()->validate([
            'confirm_restore' => ['accepted'],
        ]);

        $versions->restoreVersion($document, $version);

        return redirect()->route('documents.versions.index', [$project, $document])->with('status', 'Restore แล้วและสร้าง version ใหม่เรียบร้อย');
    }

    private function authorizeDocument(Project $project, Document $document): void
    {
        abort_unless($document->project_id === $project->id, 404);
    }

    private function authorizeVersion(Project $project, Document $document, DocumentVersion $version): void
    {
        $this->authorizeDocument($project, $document);
        abort_unless($version->document_id === $document->id && (int) $version->project_id === $project->id, 404);
    }
}
