<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectIntake;
use Illuminate\Support\Collection;

class QualityCheckService
{
    public function __construct(private readonly HealthcareQualityCheckService $healthcareQuality) {}

    public function run(Project $project): array
    {
        $project->load(['intake', 'documents']);

        $checks = collect([
            $this->check('project_name', 'มีชื่อโปรเจกต์', filled($project->name), 'ยังไม่มีชื่อโปรเจกต์'),
            $this->check('project_goal', 'มีเป้าหมายระบบ', filled($project->intake?->project_goal), 'ยังไม่ระบุเป้าหมายระบบ'),
            $this->check('problem_statement', 'มีปัญหาที่ต้องการแก้', filled($project->intake?->problem_statement), 'ยังไม่ระบุปัญหาที่ต้องการแก้'),
            $this->check('primary_users', 'มีผู้ใช้งานหลัก', filled($project->intake?->primary_users), 'ยังไม่ระบุผู้ใช้งานหลัก'),
            $this->check('project_type', 'มีประเภทระบบ', filled($project->type), 'ยังไม่ระบุประเภทระบบ'),
            $this->check('data_source', 'มี data source', filled($project->intake?->data_source), 'ยังไม่ระบุ data source', 'critical'),
            $this->check('read_write_mode', 'ระบุ read-only/read-write ชัดเจน', $this->hasKnownReadWriteMode($project), 'ยังไม่ระบุโหมดการอ่านเขียนข้อมูล'),
            $this->check('screens_required', 'มีหน้าจอหลัก', filled($project->intake?->screens_required), 'ยังไม่ระบุหน้าจอหลัก'),
            $this->warningCheck('filters_required', 'มีตัวกรองที่ต้องใช้', filled($project->intake?->filters_required), 'ยังไม่ระบุตัวกรองที่ต้องใช้'),
            $this->warningCheck('reports_or_charts', 'มีรายงาน/ตาราง/กราฟที่ต้องแสดง', $this->hasOutputDefinition($project), 'ยังไม่ระบุรายงาน ตาราง หรือกราฟที่ต้องแสดง'),
            $this->warningCheck('constraints', 'มีข้อห้าม', filled($project->intake?->constraints), 'ยังไม่ระบุข้อห้ามหรือข้อจำกัด'),
            $this->warningCheck('non_goals', 'มี non-goals', filled($project->intake?->non_goals), 'ยังไม่ระบุสิ่งที่ไม่ทำ'),
            $this->warningCheck('definition_of_done', 'มี Definition of Done', $this->documentsContain($project, 'Acceptance Criteria'), 'ยังไม่พบ Definition of Done หรือ Acceptance Criteria ในเอกสาร'),
            $this->check('target_ai_tools', 'มี target AI', ! empty($project->intake?->target_ai_tools), 'ยังไม่เลือก target AI'),
            $this->check('target_ai_prompt', 'มี prompt สำหรับ AI เป้าหมาย', $project->documents->whereIn('filename', ['CODEX_PROMPT.md', 'GPT_PROMPT.md', 'BMS_AI_PROMPT.md', 'FIGMA_PROMPT.md'])->isNotEmpty(), 'ยังไม่มี prompt document สำหรับ AI เป้าหมาย'),
            $this->warningCheck('safety_rules', 'มีข้อกำหนดด้านความปลอดภัย', $this->documentsContain($project, 'Safety'), 'ยังไม่พบข้อกำหนดด้านความปลอดภัยในเอกสาร'),
        ]);

        $checks = $checks->merge($this->healthcareQuality->run($project));

        $project->qualityChecks()->delete();
        $checks->each(fn (array $check) => $project->qualityChecks()->create([
            ...$check,
            'checked_at' => now(),
        ]));

        return [
            'checks' => $checks->all(),
            'missing' => $this->getMissingInformation($checks),
            'score' => $this->score($checks),
        ];
    }

    public function getMissingInformation(Collection $checks): array
    {
        return $checks
            ->reject(fn (array $check) => $check['status'] === 'pass')
            ->values()
            ->all();
    }

    private function check(string $key, string $label, bool $passed, string $failMessage, string $severity = 'critical'): array
    {
        return [
            'checklist_key' => $key,
            'checklist_label' => $label,
            'status' => $passed ? 'pass' : 'fail',
            'severity' => $passed ? 'info' : $severity,
            'message' => $passed ? 'ข้อมูลครบถ้วน' : $failMessage,
        ];
    }

    private function warningCheck(string $key, string $label, bool $passed, string $warningMessage): array
    {
        return [
            'checklist_key' => $key,
            'checklist_label' => $label,
            'status' => $passed ? 'pass' : 'warning',
            'severity' => $passed ? 'info' : 'warning',
            'message' => $passed ? 'ข้อมูลครบถ้วน' : $warningMessage,
        ];
    }

    private function hasKnownReadWriteMode(Project $project): bool
    {
        return filled($project->intake?->read_write_mode)
            && in_array($project->intake->read_write_mode, ProjectIntake::READ_WRITE_MODES, true);
    }

    private function hasOutputDefinition(Project $project): bool
    {
        return filled($project->intake?->reports_required) || filled($project->intake?->charts_required);
    }

    private function documentsContain(Project $project, string $needle): bool
    {
        return $project->documents->contains(fn ($document) => str_contains($document->content, $needle));
    }

    private function score(Collection $checks): int
    {
        if ($checks->isEmpty()) {
            return 0;
        }

        return (int) round(($checks->where('status', 'pass')->count() / $checks->count()) * 100);
    }
}
