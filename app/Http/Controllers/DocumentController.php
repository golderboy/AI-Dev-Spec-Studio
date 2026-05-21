<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateDocumentRequest;
use App\Http\Requests\UpdateDocumentStatusRequest;
use App\Models\Document;
use App\Models\Project;
use App\Services\DocumentGeneratorService;
use App\Services\DocumentVersionService;
use App\Services\ReviewNoteService;
use App\Services\ZipExportService;
use Illuminate\Support\Facades\Response;

class DocumentController extends Controller
{
    public function index(Project $project)
    {
        $project->load(['documents.versions', 'intake']);

        return view('documents.index', compact('project'));
    }

    public function generate(Project $project, DocumentGeneratorService $generator)
    {
        if (! $project->intake) {
            return redirect()->route('intake.edit', $project)
                ->withErrors(['intake' => 'ต้องกรอก Project Intake ก่อน generate เอกสาร']);
        }

        $generator->generate($project);

        return redirect()->route('documents.index', $project)->with('status', 'สร้างเอกสาร markdown เรียบร้อยแล้ว');
    }

    public function show(Project $project, Document $document, ReviewNoteService $reviewNotes)
    {
        $this->authorizeDocument($project, $document);

        return view('documents.show', [
            'project' => $project,
            'document' => $document,
            'reviewNotes' => $reviewNotes->forReviewable($project, $document),
        ]);
    }

    public function edit(Project $project, Document $document)
    {
        $this->authorizeDocument($project, $document);

        return view('documents.edit', [
            'project' => $project,
            'document' => $document,
            'statuses' => Document::STATUSES,
        ]);
    }

    public function update(UpdateDocumentRequest $request, Project $project, Document $document, DocumentVersionService $versions)
    {
        $this->authorizeDocument($project, $document);
        $status = $request->validated('status') ?: 'Edited';

        $versions->saveNewVersion($document, $request->validated('content'), $status, 'manual_edit');

        return redirect()->route('documents.show', [$project, $document])->with('status', 'บันทึกเอกสารเป็น version ใหม่แล้ว');
    }

    public function regenerate(Project $project, Document $document, DocumentGeneratorService $generator)
    {
        $this->authorizeDocument($project, $document);

        request()->validate([
            'confirm_regenerate' => ['accepted'],
        ]);

        $generator->generateOne($project, $document->filename);

        return redirect()->route('documents.versions.index', [$project, $document])->with('status', 'Regenerate แล้วและสร้าง version ใหม่เรียบร้อย');
    }

    public function updateStatus(UpdateDocumentStatusRequest $request, Project $project, Document $document)
    {
        $this->authorizeDocument($project, $document);
        $document->update($request->validated());

        $openRisk = $document->reviewNotes()
            ->whereIn('status', ['open', 'in_progress'])
            ->whereIn('severity', ['critical', 'high'])
            ->exists();
        $message = 'อัปเดตสถานะเอกสารแล้ว';
        if ($document->status === 'Ready' && $openRisk) {
            $message .= ' แต่ยังมี review note ระดับ critical/high เปิดอยู่';
        }

        return back()->with('status', $message);
    }

    public function download(Project $project, Document $document)
    {
        $this->authorizeDocument($project, $document);

        return Response::make($document->content, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$document->filename.'"',
        ]);
    }

    public function downloadZip(Project $project, ZipExportService $zipExport)
    {
        $zipPath = $zipExport->create($project);

        return response()->download($zipPath)->deleteFileAfterSend();
    }

    private function authorizeDocument(Project $project, Document $document): void
    {
        abort_unless($document->project_id === $project->id, 404);
    }
}
