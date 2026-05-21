<?php

namespace Database\Seeders;

use App\Models\ProjectPreset;
use Illuminate\Database\Seeder;

class ProjectPresetSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->presets() as $index => $preset) {
            ProjectPreset::updateOrCreate(
                ['slug' => $preset['slug']],
                [
                    ...$preset,
                    'category' => 'Healthcare',
                    'is_healthcare' => true,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function presets(): array
    {
        $baseDesignRules = "Clinical UI Rules\n- Use a clean hospital dashboard layout.\n- Prioritize readable tables, clear filter bars, summary cards, and accessible status badges.\n- Use red only for errors, critical alerts, or destructive actions.\n- Keep labels visible and avoid decorative UI.";
        $baseSkillRules = "Healthcare AI Dev Rules\n- Do not use real patient data in examples.\n- Do not send patient-identifiable data to external AI.\n- Keep report/dashboard workflows read-only unless explicitly approved.\n- Ask when table, field, or workflow details are unclear.";
        $basePromptRules = "Healthcare Safety Rules:\n- Do not use real patient data in examples.\n- Do not send patient-identifiable data to external AI.\n- Keep UI readable and clinical.\n- Use text labels with status colors.";

        return [
            $this->preset('Hospital Dashboard', 'hospital-dashboard', 'Dashboard', 'Hospital overview dashboard preset.', [
                'primary_users' => 'Executives, department heads, indicator owners',
                'data_source' => 'Specify source such as HOSxP, Excel, Google Sheet, or manual import',
                'screens_required' => "Executive Summary Dashboard\nDetail Table\nCase/Record Drilldown",
                'filters_required' => "Date range\nDepartment/clinic\nPatient group or insurance type if needed\nStatus",
                'constraints' => "Read-only dashboard.\nDo not modify source clinical data.\nSupport high-volume data display.",
                'reports_required' => 'Summary cards, trend chart, detail table',
            ], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('HOSxP SQL Report', 'hosxp-sql-report', 'HOSxP SQL Report', 'Safe SELECT-only report preset for HOSxP data requests.', [
                'primary_users' => 'Report owner, department head, data auditor',
                'data_source' => 'HOSxP MySQL',
                'read_write_mode' => 'Read Only',
                'known_tables' => 'Require user confirmation before SQL design',
                'known_fields' => 'Require user confirmation before SQL design',
                'screens_required' => "Report Filter Form\nResult Table\nExport View",
                'filters_required' => "Date range\nDepartment/clinic\nMain identifier such as hn/vn/an when needed",
                'constraints' => "Use SELECT-only SQL.\nDo not use INSERT, UPDATE, DELETE, DROP, ALTER, TRUNCATE.\nDo not connect to production HOSxP.\nAsk before assuming table or field names.",
                'reports_required' => 'Readable SQL report result table',
            ], $baseDesignRules."\n- Show SQL/report filters clearly before result tables.", $baseSkillRules."\nHOSxP SQL Rules\n- Use SELECT only.\n- Do not modify database state.\n- Do not guess table or field names.", $basePromptRules."\n- For HOSxP SQL report, use SELECT-only SQL.\n- Do not generate destructive SQL.", [
                ['key' => 'hosxp_select_only', 'label' => 'HOSxP SELECT-only rule'],
                ['key' => 'hosxp_known_tables', 'label' => 'Known HOSxP tables/fields'],
            ]),
            $this->preset('Patient Case Audit', 'patient-case-audit', 'Dashboard', 'Case list and audit detail preset for clinical review workflows.', [
                'primary_users' => 'Clinical auditor, quality team, department owner',
                'screens_required' => "Summary Dashboard\nCase List\nCase Detail\nRule Explanation",
                'filters_required' => "Date range\nClinic/department\nCase status\nDisease/drug/indicator group",
                'constraints' => "Protect patient-identifiable data.\nShow why each case matched criteria.\nDo not edit source records.",
            ], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('Drug/RDU Dashboard', 'drug-rdu-dashboard', 'Dashboard', 'Drug use and RDU indicator dashboard preset.', [
                'primary_users' => 'Pharmacist, PTC, quality team, executive team',
                'data_source' => 'HOSxP MySQL or drug report source',
                'screens_required' => "RDU Executive Dashboard\nIndicator Summary\nDrug/Diagnosis Case List\nRule Reference",
                'filters_required' => "Service date\nClinic/department\nDrug group\nICD/diagnosis\nIndicator/rule",
                'constraints' => 'Read-only. Do not modify prescribing or dispensing data.',
            ], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('PCU Quality Dashboard', 'pcu-quality-dashboard', 'Dashboard', 'Primary care quality indicator dashboard preset.', [], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('Lab Quality Report', 'lab-quality-report', 'Report', 'Laboratory quality and turnaround report preset.', [], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('Refer Tracking Dashboard', 'refer-tracking-dashboard', 'Dashboard', 'Referral status and tracking dashboard preset.', [], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('Asset/IT Service in Hospital', 'asset-it-service-hospital', 'CRUD Web App', 'Hospital asset and IT service request preset.', [], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('Appointment/Queue Dashboard', 'appointment-queue-dashboard', 'Dashboard', 'Appointment and queue monitoring preset.', [], $baseDesignRules, $baseSkillRules, $basePromptRules),
            $this->preset('Public Health Performance Dashboard', 'public-health-performance-dashboard', 'Dashboard', 'Public health KPI and performance dashboard preset.', [], $baseDesignRules, $baseSkillRules, $basePromptRules),
        ];
    }

    private function preset(string $name, string $slug, string $projectType, string $description, array $intake, string $designRules, string $skillRules, string $promptRules, array $qualityRules = []): array
    {
        return [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'default_project_type' => $projectType,
            'default_read_write_mode' => $intake['read_write_mode'] ?? 'Read Only',
            'default_intake_json' => [
                'read_write_mode' => $intake['read_write_mode'] ?? 'Read Only',
                'primary_users' => $intake['primary_users'] ?? 'Healthcare staff, department owner, quality team',
                'data_source' => $intake['data_source'] ?? 'Specify healthcare data source before development',
                'screens_required' => $intake['screens_required'] ?? "Summary Dashboard\nDetail Table\nFilter Bar",
                'filters_required' => $intake['filters_required'] ?? "Date range\nDepartment/clinic\nStatus",
                'constraints' => $intake['constraints'] ?? "Read-only by default.\nDo not use real patient data in examples.\nDo not send patient-identifiable data to external AI.",
                'reports_required' => $intake['reports_required'] ?? 'Readable healthcare report/dashboard output',
                'known_tables' => $intake['known_tables'] ?? null,
                'known_fields' => $intake['known_fields'] ?? null,
            ],
            'default_design_rules' => $designRules,
            'default_skill_rules' => $skillRules,
            'default_prompt_rules' => $promptRules,
            'quality_rules_json' => array_merge([
                ['key' => 'healthcare_context', 'label' => 'Healthcare context identified'],
                ['key' => 'patient_data_safety', 'label' => 'Patient data safety constraints'],
                ['key' => 'read_only_mode', 'label' => 'Read-only mode confirmed'],
                ['key' => 'clinical_ui_rules', 'label' => 'Clinical UI rules included'],
            ], $qualityRules),
        ];
    }
}
