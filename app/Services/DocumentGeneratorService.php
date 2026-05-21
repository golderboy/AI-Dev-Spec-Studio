<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Project;
use App\Models\ProjectIntake;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DocumentGeneratorService
{
    public function __construct(
        private readonly DocumentVersionService $versions,
        private readonly ClinicalDesignRuleService $clinicalDesignRules,
        private readonly HealthcarePromptRuleService $healthcarePromptRules,
    ) {}

    public function generate(Project $project): Collection
    {
        $project->load(['intake', 'healthcarePreset']);

        $intake = $project->intake;
        $files = $intake?->export_documents ?: ProjectIntake::EXPORT_DOCUMENTS;

        return collect($files)->map(function (string $filename) use ($project) {
            return $this->generateOne($project, $filename);
        });
    }

    public function generateOne(Project $project, string $filename): Document
    {
        $project->load('intake');
        $content = $this->contentFor($filename, $project, $project->intake);
        $document = Document::firstOrCreate(
            ['project_id' => $project->id, 'filename' => $filename],
            [
                'type' => Str::before($filename, '.md'),
                'title' => $this->titleFor($filename),
                'content' => '',
                'status' => 'Draft',
            ]
        );

        if (! $document->wasRecentlyCreated) {
            $document->update([
                'type' => Str::before($filename, '.md'),
                'title' => $this->titleFor($filename),
            ]);
        }

        $createdByMode = $document->versions()->exists() ? 'regenerated' : 'generated';
        $status = $createdByMode === 'generated' ? 'Generated' : 'Generated';

        $this->versions->saveNewVersion($document, $content, $status, $createdByMode);

        return $document->fresh();
    }

    private function contentFor(string $filename, Project $project, ?ProjectIntake $intake): string
    {
        return match ($filename) {
            'PROJECT_BRIEF.md' => $this->projectBrief($project, $intake),
            'REQUIREMENTS.md' => $this->requirements($project, $intake),
            'DESIGN.md' => $this->design($project, $intake),
            'SKILL.md' => $this->skill($project, $intake),
            'WORKFLOW.md' => $this->workflow($project, $intake),
            'CODEX_PROMPT.md' => $this->codexPrompt($project, $intake),
            'GPT_PROMPT.md' => $this->gptPrompt($project, $intake),
            'BMS_AI_PROMPT.md' => $this->bmsPrompt($project, $intake),
            'FIGMA_PROMPT.md' => $this->figmaPrompt($project, $intake),
            default => $this->projectBrief($project, $intake),
        };
    }

    private function projectBrief(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Project Brief', [
            'Problem Statement' => $intake?->problem_statement,
            'Goal' => $intake?->project_goal,
            'Primary Users' => $intake?->primary_users,
            'Secondary Users' => $intake?->secondary_users,
            'Project Type' => $project->type,
            'Status' => $project->status,
            'Summary' => $project->summary,
        ]);
    }

    private function requirements(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Requirements', [
            'Scope' => $intake?->project_goal,
            'Data Source' => $intake?->data_source,
            'Read/Write Mode' => $intake?->read_write_mode,
            'Known Tables' => $intake?->known_tables,
            'Known Fields' => $intake?->known_fields,
            'Screens Required' => $intake?->screens_required,
            'Filters Required' => $intake?->filters_required,
            'Reports Required' => $intake?->reports_required,
            'Charts Required' => $intake?->charts_required,
            'Constraints' => $intake?->constraints,
            'Non Goals' => $intake?->non_goals,
            'Acceptance Criteria' => "- Required intake fields are complete.\n- Generated documents can be previewed and exported.\n- Destructive actions require confirmation.",
            'Healthcare Context' => $this->healthcareSection($project),
        ]);
    }

    private function design(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Design', [
            'Layout' => 'Clean Bootstrap 5 desktop-first layout with readable forms, tables, and status badges.',
            'Screens' => $intake?->screens_required,
            'Filters' => $intake?->filters_required,
            'Tables' => 'Tables must include empty states and code/table/field names should use monospace styling.',
            'Safety UI' => 'Use red only for error, critical, or destructive actions. Destructive buttons require confirmation.',
            'Clinical UI Rules' => $project->healthcarePreset ? $this->clinicalDesignRules->buildDesignRuleBlock($project->healthcarePreset) : null,
            'Notes' => $intake?->notes,
        ]);
    }

    private function skill(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Skill', [
            'Workflow' => 'Read PROJECT_BRIEF.md, REQUIREMENTS.md, DESIGN.md, then work phase by phase.',
            'Test Rule' => 'Run available tests, lint, and build commands. Review errors before reporting done.',
            'Safety Rules' => "Do not send patient data to cloud AI without masking.\nDo not store API keys in the database.\nDo not generate destructive SQL for report/dashboard projects.",
            'Healthcare AI Dev Rules' => $project->healthcarePreset?->default_skill_rules,
            'Constraints' => $intake?->constraints,
        ]);
    }

    private function workflow(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Workflow', [
            'Phase 1' => 'Project Foundation and Manual Spec Builder.',
            'Current Status' => $project->status,
            'Quality Gate' => "Intake complete\nDocuments generated\nPreview checked\nExport ready",
            'Open Notes' => $intake?->notes,
        ]);
    }

    private function codexPrompt(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Codex Prompt', [
            'Project Context' => $project->summary ?: $intake?->project_goal,
            'Phase To Execute' => 'Use the phase stated by the project owner. Do not jump ahead.',
            'Files To Read' => "PROJECT_BRIEF.md\nREQUIREMENTS.md\nDESIGN.md\nSKILL.md\nWORKFLOW.md",
            'Files Allowed To Edit' => "app/*\nresources/views/*\nroutes/web.php\ndatabase/migrations/*",
            'Files Forbidden To Edit' => ".env\nproduction config\nvendor/*\nnode_modules/*",
            'Verification Checklist' => "Run tests\nRun build if frontend assets changed\nReview generated UI manually",
            'Healthcare Safety Rules' => $this->healthcarePromptRules->buildRules($project),
            'Expected Output' => 'Summarize changed files, tests run, and remaining uncertainty.',
        ]);
    }

    private function gptPrompt(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'GPT Prompt', [
            'Task' => 'Review requirements, find missing information, and suggest clearer acceptance criteria.',
            'Context' => $intake?->project_goal,
            'Constraints' => $intake?->constraints,
            'Healthcare Review Rules' => $this->healthcarePromptRules->buildRules($project),
            'Output' => 'Return concise questions, risk list, and improved requirement wording.',
        ]);
    }

    private function bmsPrompt(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'BMS AI Prompt', [
            'Task' => 'Create a simple, safe implementation plan from the requirement.',
            'Mode' => $intake?->read_write_mode,
            'Data Source' => $intake?->data_source,
            'Do Not' => 'Do not modify production data. Prefer SELECT-only SQL for reports.',
            'Healthcare Rules' => $this->healthcarePromptRules->buildRules($project),
        ]);
    }

    private function figmaPrompt(Project $project, ?ProjectIntake $intake): string
    {
        return $this->markdown($project, 'Figma Prompt', [
            'Task' => 'Design a clean Bootstrap-like desktop web UI.',
            'Screens' => $intake?->screens_required,
            'Components' => 'Project list, intake form, document preview, status badge, export controls.',
            'Style Rules' => 'Readable first, restrained colors, clear labels, no placeholder-only inputs.',
            'Healthcare UI Style' => $this->healthcarePromptRules->buildFigmaHealthcareRules($project) ?: null,
        ]);
    }

    private function healthcareSection(Project $project): ?string
    {
        if (! $project->healthcarePreset?->is_healthcare) {
            return null;
        }

        return "Preset: {$project->healthcarePreset->name}\nRead-only by default.\nDo not use real patient data in examples.\nDo not send patient-identifiable data to external AI.\n".$project->healthcarePreset->default_prompt_rules;
    }

    private function markdown(Project $project, string $title, array $sections): string
    {
        $body = [
            '# '.$title,
            '',
            '- Project: '.$project->name,
            '- Slug: `'.$project->slug.'`',
            '- Type: '.$project->type,
            '- Status: '.$project->status,
            '- Generated At: '.now()->toDateTimeString(),
            '',
        ];

        foreach ($sections as $heading => $content) {
            $body[] = '## '.$heading;
            $body[] = trim((string) ($content ?: 'TBD'));
            $body[] = '';
        }

        return implode("\n", $body);
    }

    private function titleFor(string $filename): string
    {
        return match ($filename) {
            'PROJECT_BRIEF.md' => 'Project Brief',
            'REQUIREMENTS.md' => 'Requirements',
            'DESIGN.md' => 'Design',
            'SKILL.md' => 'Skill',
            'WORKFLOW.md' => 'Workflow',
            'CODEX_PROMPT.md' => 'Codex Prompt',
            'GPT_PROMPT.md' => 'GPT Prompt',
            'BMS_AI_PROMPT.md' => 'BMS AI Prompt',
            'FIGMA_PROMPT.md' => 'Figma Prompt',
            default => Str::headline(Str::before($filename, '.md')),
        };
    }
}
