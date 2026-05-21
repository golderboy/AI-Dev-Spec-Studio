<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectIntake;
use ZipArchive;

class ZipExportService
{
    public function __construct(
        private readonly ExportReadinessService $readiness,
        private readonly ReviewSummaryService $summary,
    ) {}

    public function create(Project $project): string
    {
        $project->load(['documents', 'generatedPrompts']);
        $readiness = $this->readiness->run($project);

        $directory = storage_path('app/exports');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $zipPath = $directory.'/'.$project->slug.'-documents.zip';
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $documents = $project->documents->keyBy('filename');
        foreach ($this->exportFilenames($project) as $filename) {
            $zip->addFromString(
                'documents/'.$filename,
                $documents->get($filename)?->content ?: "This document has not been generated yet.\n"
            );
        }

        foreach ($project->generatedPrompts as $prompt) {
            $zip->addFromString('prompts/'.$prompt->filename, $prompt->content);
        }

        $zip->addFromString('review/REVIEW_SUMMARY.md', $this->summary->generate($project->fresh()));
        $zip->addFromString('review/EXPORT_READINESS.md', $this->readiness->toMarkdown($readiness));

        $zip->close();

        return $zipPath;
    }

    private function exportFilenames(Project $project): array
    {
        $configured = $project->intake?->export_documents ?: ProjectIntake::EXPORT_DOCUMENTS;
        $required = [
            'PROJECT_BRIEF.md',
            'REQUIREMENTS.md',
            'DESIGN.md',
            'SKILL.md',
            'CODEX_PROMPT.md',
        ];

        return array_values(array_unique([...$required, ...$configured]));
    }
}
