<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyAiResponseRequest;
use App\Models\Document;
use App\Models\Project;
use App\Services\AiResponseApplyService;

class AiResponseApplyController extends Controller
{
    public function saveAsNote(ApplyAiResponseRequest $request, Project $project, AiResponseApplyService $apply)
    {
        $sourceType = $request->validated('ai_message_id') ? 'ai_message' : ($request->validated('ai_run_id') ? 'ai_run' : null);
        $sourceId = $request->validated('ai_message_id') ?: $request->validated('ai_run_id');

        $apply->saveAsProjectNote($project, $request->validated('content'), $request->validated('title'), $sourceType, $sourceId);

        return back()->with('status', 'บันทึกเป็น note แล้ว');
    }

    public function saveAsDocument(ApplyAiResponseRequest $request, Project $project, AiResponseApplyService $apply)
    {
        $apply->saveAsNewDocumentDraft($project, $request->validated('content'), $request->validated('title'));

        return back()->with('status', 'บันทึกเป็น document draft แล้ว');
    }

    public function appendToDocument(ApplyAiResponseRequest $request, Project $project, AiResponseApplyService $apply)
    {
        $document = Document::where('project_id', $project->id)->findOrFail($request->validated('target_document_id'));
        $apply->appendToDocument($document, $request->validated('content'));

        return back()->with('status', 'append เข้า document แล้ว');
    }
}
