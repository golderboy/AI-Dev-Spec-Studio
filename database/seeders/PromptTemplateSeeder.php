<?php

namespace Database\Seeders;

use App\Models\AiProfile;
use App\Models\PromptTemplate;
use Illuminate\Database\Seeder;

class PromptTemplateSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->templates() as [$profileSlug, $name, $type, $filename, $content]) {
            $profile = AiProfile::where('slug', $profileSlug)->first();

            PromptTemplate::updateOrCreate(['prompt_type' => $type], [
                'ai_profile_id' => $profile?->id,
                'name' => $name,
                'filename' => $filename,
                'content' => $content,
                'is_active' => true,
            ]);
        }
    }

    private function templates(): array
    {
        return [
            ['gpt', 'GPT Analysis Prompt', 'GPT_ANALYSIS_PROMPT', 'GPT_ANALYSIS_PROMPT.md', "# GPT Analysis Prompt\n\n## Role\nYou are an expert system analyst and AI development consultant.\n\n## Project Context\nProject name: {{ project.name }}\nProject type: {{ project.project_type }}\nGoal: {{ intake.project_goal }}\nProblem: {{ intake.problem_statement }}\nUsers: {{ intake.primary_users }}\nData source: {{ intake.data_source }}\nRead/write mode: {{ intake.read_write_mode }}\n\n## Current Documents\n### REQUIREMENTS.md\n{{ documents.REQUIREMENTS }}\n\n### DESIGN.md\n{{ documents.DESIGN }}\n\n### SKILL.md\n{{ documents.SKILL }}\n\n## What I Need You To Do\nAnalyze missing information, ambiguous scope, risky assumptions, weak Definition of Done, UI gaps, data source gaps, and safety constraints.\n\n## Output Format\nReturn Summary, Problems found, Missing questions, Suggested improvements, and Recommended next step.\n"],
            ['codex', 'Codex Build Prompt', 'CODEX_BUILD_PROMPT', 'CODEX_BUILD_PROMPT.md', "# Codex Build Prompt\n\nYou are working inside an existing code repository.\n\n## Read First\nREQUIREMENTS.md\nDESIGN.md\nSKILL.md\nWORKFLOW.md\n\n## Project Context\nProject name: {{ project.name }}\nProject type: {{ project.project_type }}\nCurrent phase: {{ current_phase.name }}\nGoal: {{ intake.project_goal }}\n\n## Scope\nDo only the current phase.\n\n## Out of Scope\nDo not implement future phases.\nDo not add unrelated features.\nDo not change production configuration.\nDo not modify `.env`.\n\n## Implementation Rules\nBefore coding, summarize a short implementation blueprint.\nDo only the current phase.\nDo not implement future phases.\nRun verification commands if available.\nSummarize changed files and test results.\n\n## Verification Commands\nphp artisan migrate\nphp artisan route:list\nphp artisan test\nnpm run build\n\n## Final Response Format\nWhat was implemented, files changed, migrations added, verification results, known limitations.\n"],
            ['codex', 'Codex Review Prompt', 'CODEX_REVIEW_PROMPT', 'CODEX_REVIEW_PROMPT.md', "# Codex Review Prompt\n\n## Review Goal\nReview the current implementation against the project requirements.\n\n## Files to Review\nREQUIREMENTS.md\nDESIGN.md\nSKILL.md\n\n## Requirement Checklist\n{{ documents.REQUIREMENTS }}\n\n## Bug Risk Checklist\nCheck incomplete features, validation gaps, and route errors.\n\n## Security Checklist\nCheck sensitive data handling, destructive actions, and unsafe SQL.\n\n## Performance Checklist\nCheck expensive queries and unnecessary heavy UI.\n\n## Do Not Refactor Unless Needed\nKeep fixes minimal and scoped.\n\n## Output Format\nFindings, severity, suggested fixes, files inspected, files changed, verification results.\n"],
            ['bms-ai', 'BMS AI Short Prompt', 'BMS_AI_SHORT_PROMPT', 'BMS_AI_SHORT_PROMPT.md', "สร้างหน้ารายงานจากข้อมูลนี้\n\nเป้าหมาย:\n{{ intake.project_goal }}\n\nข้อมูล:\n{{ intake.data_source }}\n\nหน้าจอต้องมี:\n{{ intake.screens_required }}\n\nตัวกรอง:\n{{ intake.filters_required }}\n\nข้อห้าม:\n{{ intake.constraints }}\n\nให้ทำเฉพาะงานนี้ ห้ามทำเกินขอบเขต\n"],
            ['figma-ai', 'Figma UI Prompt', 'FIGMA_UI_PROMPT', 'FIGMA_UI_PROMPT.md', "Create a clean and readable UI design for this system.\n\n## Product Type\n{{ project.project_type }}\n\n## User\n{{ intake.primary_users }}\n\n## Goal\n{{ intake.project_goal }}\n\n## Screens\n{{ intake.screens_required }}\n\n## Components\n{{ intake.reports_required }}\n{{ intake.charts_required }}\n\n## Data Display\n{{ intake.data_source }}\n\n## Visual Style\nUse a clean, professional, clinical-style layout if this is a hospital or public health system.\n\n## Accessibility\nUse clear hierarchy, readable tables, clear filters, accessible status badges, and error-prevention UI.\n\n## Do Not Include\nDo not create playful or decorative UI. Do not use red except for errors, critical alerts, or destructive actions.\n"],
            ['general-ai-dev', 'General AI Dev Prompt', 'GENERAL_AI_DEV_PROMPT', 'GENERAL_AI_DEV_PROMPT.md', "# General AI Dev Prompt\n\n## Project Context\n{{ project.name }}\n\n## Task\nHelp implement or improve this project based on the following requirements.\n\n## Constraints\n{{ intake.constraints }}\n\n## Step-by-step Workflow\n1. Think before coding.\n2. Summarize the plan first.\n3. Work phase by phase.\n4. Do not implement unrelated features.\n5. Verify the result.\n\n## Definition of Done\n{{ documents.REQUIREMENTS }}\n\n## Verification\nRun available tests and build commands.\n\n## Expected Output\nReturn a clear implementation plan or completed work summary.\n"],
        ];
    }
}
