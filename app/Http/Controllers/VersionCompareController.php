<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\GeneratedPrompt;
use App\Models\Project;
use App\Services\VersionCompareService;
use Illuminate\Http\Request;

class VersionCompareController extends Controller
{
    public function compareDocuments(Request $request, Project $project, Document $document, VersionCompareService $compare)
    {
        abort_unless($document->project_id === $project->id, 404);
        $data = $request->validate([
            'from' => ['required', 'integer', 'different:to'],
            'to' => ['required', 'integer'],
        ]);
        $from = $document->versions()->where('version_number', $data['from'])->firstOrFail();
        $to = $document->versions()->where('version_number', $data['to'])->firstOrFail();

        return view('versions.compare', [
            'project' => $project,
            'title' => $document->filename,
            'backRoute' => route('documents.versions.index', [$project, $document]),
            'comparison' => $compare->compare($from, $to),
        ]);
    }

    public function comparePrompts(Request $request, Project $project, GeneratedPrompt $generatedPrompt, VersionCompareService $compare)
    {
        abort_unless($generatedPrompt->project_id === $project->id, 404);
        $data = $request->validate([
            'from' => ['required', 'integer', 'different:to'],
            'to' => ['required', 'integer'],
        ]);
        $from = $generatedPrompt->versions()->where('version_number', $data['from'])->firstOrFail();
        $to = $generatedPrompt->versions()->where('version_number', $data['to'])->firstOrFail();

        return view('versions.compare', [
            'project' => $project,
            'title' => $generatedPrompt->filename,
            'backRoute' => route('prompts.versions.index', [$project, $generatedPrompt]),
            'comparison' => $compare->compare($from, $to),
        ]);
    }
}
