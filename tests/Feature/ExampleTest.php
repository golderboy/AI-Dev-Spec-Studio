<?php

namespace Tests\Feature;

use App\Models\AiProfile;
use App\Models\AiProvider;
use App\Models\Project;
use App\Models\ProjectIntake;
use App\Models\ProjectPreset;
use App\Models\PromptTemplate;
use App\Models\WorkflowState;
use App\Services\ZipExportService;
use Database\Seeders\AiProfileSeeder;
use Database\Seeders\AiProviderSeeder;
use Database\Seeders\ProjectPresetSeeder;
use Database\Seeders\PromptTemplateSeeder;
use Database\Seeders\WorkflowStateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use ZipArchive;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_can_be_created(): void
    {
        $response = $this->post(route('projects.store'), [
            'name' => 'Ward Dashboard',
            'slug' => 'ward-dashboard',
            'type' => 'Dashboard',
            'status' => 'Draft',
            'summary' => 'Daily ward operations dashboard.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', ['slug' => 'ward-dashboard']);
    }

    public function test_intake_generates_markdown_documents(): void
    {
        $project = $this->projectWithDocuments();

        $this->assertDatabaseHas('documents', [
            'project_id' => $project->id,
            'filename' => 'PROJECT_BRIEF.md',
            'status' => 'Generated',
        ]);
        $this->assertDatabaseHas('documents', [
            'project_id' => $project->id,
            'filename' => 'CODEX_PROMPT.md',
        ]);
        $this->assertDatabaseHas('document_versions', [
            'project_id' => $project->id,
            'version_number' => 1,
            'created_by_mode' => 'generated',
        ]);

        $this->get(route('documents.zip', $project))
            ->assertOk()
            ->assertHeader('content-disposition');
    }

    public function test_document_can_be_edited_regenerated_and_restored_with_versions(): void
    {
        $project = $this->projectWithDocuments();
        $document = $project->documents()->where('filename', 'REQUIREMENTS.md')->firstOrFail();

        $this->put(route('documents.update', [$project, $document]), [
            'content' => $document->content."\n\nManual edit.",
            'status' => 'Need Review',
        ])->assertRedirect(route('documents.show', [$project, $document]));

        $this->assertDatabaseHas('documents', ['id' => $document->id, 'status' => 'Need Review']);
        $this->assertSame(2, $document->fresh()->versions()->count());

        $this->post(route('documents.regenerate', [$project, $document]), [
            'confirm_regenerate' => '1',
        ])->assertRedirect(route('documents.versions.index', [$project, $document]));

        $this->assertDatabaseHas('document_versions', [
            'document_id' => $document->id,
            'version_number' => 3,
            'created_by_mode' => 'regenerated',
        ]);

        $versionOne = $document->versions()->where('version_number', 1)->firstOrFail();
        $this->post(route('documents.versions.restore', [$project, $document, $versionOne]), [
            'confirm_restore' => '1',
        ])->assertRedirect(route('documents.versions.index', [$project, $document]));

        $this->assertDatabaseHas('documents', ['id' => $document->id, 'status' => 'Restored']);
        $this->assertSame(4, $document->fresh()->versions()->count());
    }

    public function test_quality_gate_records_missing_information(): void
    {
        $project = Project::create([
            'name' => 'Incomplete Project',
            'slug' => 'incomplete-project',
            'type' => 'Dashboard',
            'status' => 'Draft',
        ]);

        $project->intake()->create([
            'project_goal' => 'Need dashboard',
            'read_write_mode' => 'Read Only',
            'export_documents' => ProjectIntake::EXPORT_DOCUMENTS,
            'target_ai_tools' => [],
        ]);

        $this->post(route('quality.run', $project))->assertRedirect(route('quality.show', $project));

        $this->assertDatabaseHas('quality_checks', [
            'project_id' => $project->id,
            'checklist_key' => 'data_source',
            'status' => 'fail',
        ]);
    }

    public function test_prompt_factory_generates_edits_restores_and_exports_prompts(): void
    {
        $this->seed([AiProfileSeeder::class, PromptTemplateSeeder::class]);
        $project = $this->projectWithDocuments();
        $profile = AiProfile::where('slug', 'codex')->firstOrFail();

        foreach (PromptTemplate::pluck('prompt_type') as $promptType) {
            $this->post(route('prompts.generate', $project), [
                'prompt_type' => $promptType,
                'ai_profile_id' => $profile->id,
                'current_phase' => 'Phase 3',
                'source_documents' => ['REQUIREMENTS.md', 'DESIGN.md', 'SKILL.md'],
            ])->assertRedirect();
        }

        $this->assertSame(6, $project->fresh()->generatedPrompts()->count());
        $prompt = $project->fresh()->generatedPrompts()->where('prompt_type', 'CODEX_BUILD_PROMPT')->firstOrFail();
        $this->assertStringContainsString('Do only the current phase', $prompt->content);

        $this->put(route('prompts.update', [$project, $prompt]), [
            'content' => $prompt->content."\nManual prompt edit.",
            'status' => 'Need Review',
        ])->assertRedirect(route('prompts.show', [$project, $prompt]));

        $this->assertSame(2, $prompt->fresh()->versions()->count());
        $versionOne = $prompt->versions()->where('version_number', 1)->firstOrFail();

        $this->post(route('prompts.versions.restore', [$project, $prompt, $versionOne]), [
            'confirm_restore' => '1',
        ])->assertRedirect(route('prompts.versions.index', [$project, $prompt]));

        $this->assertDatabaseHas('generated_prompts', ['id' => $prompt->id, 'status' => 'Restored']);
        $this->assertSame(3, $prompt->fresh()->versions()->count());

        $this->get(route('documents.zip', $project))
            ->assertOk()
            ->assertHeader('content-disposition');
    }

    public function test_manual_ai_workspace_previews_masks_stores_pasted_response_logs_and_applies_response(): void
    {
        $this->seed(AiProviderSeeder::class);
        $project = $this->projectWithDocuments();

        $previewResponse = $this->from(route('ai.workspace', $project))->post(route('ai.preview', $project), [
            'mode' => 'interview',
            'user_message' => 'HN 1234567890123 phone 0812345678',
            'context_options' => ['project_brief', 'intake', 'requirements'],
            'auto_mask' => '1',
        ]);
        $previewResponse->assertRedirect(route('ai.workspace', $project));
        $this->assertTrue(session('mask_result')['has_sensitive_data']);

        $this->post(route('ai.manual-response', $project), [
            'mode' => 'interview',
            'prompt_preview' => 'CID 1234567890123',
            'manual_response' => 'Manual AI draft response',
            'confirm_send' => '1',
            'auto_mask' => '1',
        ])->assertRedirect(route('ai.workspace', $project));

        $this->assertDatabaseHas('ai_runs', [
            'project_id' => $project->id,
            'status' => 'success',
            'model' => 'manual',
            'input_prompt' => 'CID 1234567890123',
            'output_response' => 'Manual AI draft response',
        ]);
        $this->assertDatabaseHas('ai_runs', ['project_id' => $project->id, 'ai_provider_id' => null]);
        $this->assertDatabaseHas('ai_messages', ['project_id' => $project->id, 'role' => 'assistant', 'content' => 'Manual AI draft response']);

        $assistantMessage = $project->fresh()->aiMessages()->where('role', 'assistant')->firstOrFail();
        $this->post(route('ai.apply.note', $project), [
            'ai_message_id' => $assistantMessage->id,
            'content' => 'Manual AI draft response',
            'title' => 'AI Note',
        ])->assertRedirect();
        $this->assertDatabaseHas('project_notes', [
            'project_id' => $project->id,
            'title' => 'AI Note',
            'source_type' => 'ai_message',
            'source_id' => $assistantMessage->id,
        ]);

        $this->post(route('ai.apply.document', $project), [
            'ai_message_id' => $assistantMessage->id,
            'content' => 'Manual AI draft response',
            'title' => 'AI Draft',
        ])->assertRedirect();
        $this->assertDatabaseHas('documents', ['project_id' => $project->id, 'type' => 'AI_DRAFT']);

        $document = $project->documents()->firstOrFail();
        $this->post(route('ai.apply.append-document', $project), [
            'ai_message_id' => $assistantMessage->id,
            'content' => 'Append response',
            'target_document_id' => $document->id,
        ])->assertRedirect();
        $this->assertStringContainsString('Append response', $document->fresh()->content);
    }

    public function test_ai_provider_alias_redirects_and_cloud_connection_test_is_rejected_in_phase_four_c(): void
    {
        $provider = AiProvider::create([
            'provider_name' => 'Connection Test Provider',
            'slug' => 'connection-test-provider',
            'provider_type' => 'openai_compatible',
            'api_base_url' => 'https://provider.test/v1',
            'api_key_env_name' => 'AI_PROVIDER_TEST_KEY',
            'default_model' => 'connection-model',
            'default_temperature' => 0.1,
            'timeout_seconds' => 10,
            'is_active' => true,
        ]);

        $this->get('/projects/ai-providers')->assertRedirect('/ai-providers');
        $response = $this->from(route('ai-providers.index'))->post(route('ai-providers.test', $provider));
        $response->assertRedirect(route('ai-providers.index'));
        $response->assertSessionHasErrors('provider');
    }

    public function test_local_ai_provider_lists_models_sends_prompt_and_logs_response(): void
    {
        $this->seed(AiProviderSeeder::class);
        $project = $this->projectWithDocuments();
        $provider = AiProvider::where('slug', 'ollama-local-native')->firstOrFail();

        Http::fake([
            'http://127.0.0.1:11434/api/tags' => Http::response([
                'models' => [
                    ['name' => 'llama3.2:latest'],
                    ['name' => 'qwen2.5:latest'],
                ],
            ], 200),
            'http://127.0.0.1:11434/api/chat' => Http::response([
                'message' => ['content' => 'Local AI draft response'],
            ], 200),
        ]);

        $this->post(route('ai-providers.models', $provider))
            ->assertRedirect()
            ->assertSessionHas('local_models');

        $this->post(route('ai-providers.test', $provider))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->post(route('ai.local-send', $project), [
            'mode' => 'critic',
            'ai_provider_id' => $provider->id,
            'prompt_preview' => 'Review this local prompt',
            'confirm_send' => '1',
            'auto_mask' => '1',
        ])->assertRedirect(route('ai.workspace', $project));

        $this->assertDatabaseHas('ai_runs', [
            'project_id' => $project->id,
            'ai_provider_id' => $provider->id,
            'model' => $provider->default_model,
            'status' => 'success',
            'input_prompt' => 'Review this local prompt',
            'output_response' => 'Local AI draft response',
        ]);
        $this->assertDatabaseHas('ai_messages', [
            'project_id' => $project->id,
            'role' => 'assistant',
            'content' => 'Local AI draft response',
        ]);

        Http::assertSent(fn ($request) => str_contains($request->url(), '127.0.0.1:11434/api/chat')
            && $request['model'] === $provider->default_model);
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'api.openai.com'));
    }

    public function test_healthcare_preset_applies_rules_to_intake_documents_prompts_and_quality_gate(): void
    {
        $this->seed([AiProfileSeeder::class, PromptTemplateSeeder::class, ProjectPresetSeeder::class]);
        $project = Project::create([
            'name' => 'HOSxP Preset Project',
            'slug' => 'hosxp-preset-project',
            'type' => 'Report',
            'status' => 'Draft',
        ]);
        $project->intake()->create([
            'project_goal' => 'Need safe HOSxP report.',
            'read_write_mode' => 'Read Only',
            'target_ai_tools' => ['Codex', 'BMS AI'],
            'export_documents' => ProjectIntake::EXPORT_DOCUMENTS,
        ]);
        $preset = ProjectPreset::where('slug', 'hosxp-sql-report')->firstOrFail();

        $this->get(route('project-presets.index'))->assertOk()->assertSee('HOSxP SQL Report');
        $this->get(route('presets.preview', [$project, $preset]))->assertOk()->assertSee('SELECT-only');
        $this->post(route('presets.apply', [$project, $preset]), [
            'apply_mode' => 'append_missing',
            'confirm_apply' => '1',
        ])->assertRedirect(route('presets.index', $project));

        $project = $project->fresh(['intake', 'healthcarePreset']);
        $this->assertSame($preset->id, $project->healthcare_preset_id);
        $this->assertSame('HOSxP SQL Report', $project->type);
        $this->assertStringContainsString('HOSxP MySQL', $project->intake->data_source);
        $this->assertDatabaseHas('preset_apply_logs', [
            'project_id' => $project->id,
            'project_preset_id' => $preset->id,
            'apply_mode' => 'append_missing',
        ]);

        $this->post(route('documents.generate', $project))->assertRedirect(route('documents.index', $project));
        $this->assertStringContainsString('Healthcare Safety Rules', $project->fresh()->documents()->where('filename', 'REQUIREMENTS.md')->firstOrFail()->content);
        $this->assertStringContainsString('Clinical UI Rules', $project->fresh()->documents()->where('filename', 'DESIGN.md')->firstOrFail()->content);
        $this->assertStringContainsString('HOSxP SQL Rules', $project->fresh()->documents()->where('filename', 'SKILL.md')->firstOrFail()->content);

        $profile = AiProfile::where('slug', 'bms-ai')->firstOrFail();
        $this->post(route('prompts.generate', $project), [
            'prompt_type' => 'BMS_AI_SHORT_PROMPT',
            'ai_profile_id' => $profile->id,
            'current_phase' => 'Phase 5',
            'source_documents' => ['REQUIREMENTS.md', 'DESIGN.md', 'SKILL.md'],
        ])->assertRedirect();
        $this->assertStringContainsString('SELECT-only', $project->fresh()->generatedPrompts()->where('prompt_type', 'BMS_AI_SHORT_PROMPT')->firstOrFail()->content);

        $this->post(route('quality.run', $project))->assertRedirect(route('quality.show', $project));
        $this->assertDatabaseHas('quality_checks', [
            'project_id' => $project->id,
            'checklist_key' => 'hosxp_select_only',
            'status' => 'pass',
        ]);

        $this->get(route('documents.zip', $project))->assertOk()->assertHeader('content-disposition');
    }

    public function test_workflow_phase_reviews_version_compare_readiness_summary_and_zip_review_files(): void
    {
        $this->seed([AiProfileSeeder::class, PromptTemplateSeeder::class, WorkflowStateSeeder::class]);
        $project = $this->projectWithDocuments();
        $state = WorkflowState::where('name', 'Document Draft')->firstOrFail();

        $this->get(route('workflow.show', $project))->assertOk()->assertSee('Workflow Board');
        $this->patch(route('workflow.state', $project), [
            'workflow_state_id' => $state->id,
            'note' => 'Move into document drafting.',
        ])->assertRedirect();
        $this->assertDatabaseHas('project_workflow_histories', [
            'project_id' => $project->id,
            'to_workflow_state_id' => $state->id,
            'note' => 'Move into document drafting.',
        ]);

        $this->get(route('phases.index', $project))->assertOk()->assertSee('Phase Definitions');
        $phase = $project->fresh()->phaseDefinitions()->firstOrFail();
        $this->put(route('phases.update', [$project, $phase]), [
            'phase_name' => $phase->phase_name,
            'phase_order' => $phase->phase_order,
            'description' => 'Updated phase description',
            'scope' => 'Only Phase 6 workflow review.',
            'out_of_scope' => 'No GitHub integration.',
            'definition_of_done' => 'Workflow, review and export readiness pass.',
            'status' => 'In Progress',
        ])->assertRedirect();
        $this->post(route('phases.checklist.store', [$project, $phase]), [
            'item_label' => 'Readiness check recorded',
            'is_required' => '1',
            'status' => 'pending',
        ])->assertRedirect();
        $item = $phase->fresh()->checklistItems()->where('item_label', 'Readiness check recorded')->firstOrFail();
        $this->patch(route('phases.checklist.update', [$project, $phase, $item]), [
            'item_label' => $item->item_label,
            'is_required' => '1',
            'status' => 'passed',
            'evidence_note' => 'Feature test',
        ])->assertRedirect();
        $this->assertDatabaseHas('phase_checklist_items', ['id' => $item->id, 'status' => 'passed']);

        $document = $project->documents()->where('filename', 'REQUIREMENTS.md')->firstOrFail();
        $this->post(route('reviews.store', $project), [
            'title' => 'Critical missing acceptance detail',
            'content' => 'Add acceptance criteria before export.',
            'status' => 'open',
            'severity' => 'critical',
            'source_type' => 'manual',
            'reviewable_target' => 'document:'.$document->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('review_notes', [
            'project_id' => $project->id,
            'reviewable_type' => $document::class,
            'reviewable_id' => $document->id,
            'severity' => 'critical',
        ]);
        $this->get(route('documents.show', [$project, $document]))->assertOk()->assertSee('Critical missing acceptance detail');

        $this->post(route('export-readiness.run', $project))->assertRedirect(route('export-readiness.show', $project));
        $this->assertDatabaseHas('export_readiness_checks', ['project_id' => $project->id, 'status' => 'blocked']);

        $note = $project->fresh()->reviewNotes()->firstOrFail();
        $this->patch(route('reviews.status', [$project, $note]), ['status' => 'resolved'])->assertRedirect();
        $this->get(route('reviews.index', [$project, 'status' => 'resolved']))->assertOk()->assertSee('Critical missing acceptance detail');

        $this->put(route('documents.update', [$project, $document]), [
            'content' => $document->content."\n\nAcceptance criteria added.",
            'status' => 'Need Review',
        ])->assertRedirect();
        $this->get(route('documents.versions.compare', [
            'project' => $project,
            'document' => $document,
            'from' => 1,
            'to' => 2,
        ]))->assertOk()->assertSee('Version Compare');

        $profile = AiProfile::where('slug', 'codex')->firstOrFail();
        $this->post(route('prompts.generate', $project), [
            'prompt_type' => 'CODEX_BUILD_PROMPT',
            'ai_profile_id' => $profile->id,
            'current_phase' => 'Phase 6',
            'source_documents' => ['REQUIREMENTS.md', 'DESIGN.md', 'SKILL.md'],
        ])->assertRedirect();
        $prompt = $project->fresh()->generatedPrompts()->where('prompt_type', 'CODEX_BUILD_PROMPT')->firstOrFail();
        $this->put(route('prompts.update', [$project, $prompt]), [
            'content' => $prompt->content."\nManual prompt review edit.",
            'status' => 'Need Review',
        ])->assertRedirect();
        $this->get(route('prompts.versions.compare', [
            'project' => $project,
            'generatedPrompt' => $prompt,
            'from' => 1,
            'to' => 2,
        ]))->assertOk()->assertSee('Version Compare');

        $this->post(route('review-summary.generate', $project))->assertOk()->assertSee('Review Summary');

        $zipPath = app(ZipExportService::class)->create($project->fresh());
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($zipPath));
        $this->assertNotFalse($zip->locateName('review/REVIEW_SUMMARY.md'));
        $this->assertNotFalse($zip->locateName('review/EXPORT_READINESS.md'));
        $zip->close();
    }

    public function test_project_index_has_empty_state(): void
    {
        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('ยังไม่มีโปรเจกต์');
    }

    private function projectWithDocuments(): Project
    {
        $project = Project::create([
            'name' => 'HOSxP Report',
            'slug' => 'hosxp-report-'.uniqid(),
            'type' => 'HOSxP SQL Report',
            'status' => 'Draft',
        ]);

        $this->put(route('intake.update', $project), $this->validIntake());
        $this->post(route('documents.generate', $project))->assertRedirect(route('documents.index', $project));

        return $project->fresh();
    }

    private function validIntake(): array
    {
        return [
            'problem_statement' => 'Users need a safer report request workflow.',
            'project_goal' => 'Generate complete specs before development.',
            'primary_users' => 'Analysts',
            'secondary_users' => 'Developers',
            'data_source' => 'HOSxP replica',
            'read_write_mode' => 'Read Only',
            'known_tables' => 'ovst, patient',
            'known_fields' => 'hn, vstdate',
            'screens_required' => 'Project list, intake, document preview',
            'filters_required' => 'Status, type',
            'reports_required' => 'Markdown package',
            'charts_required' => 'None',
            'constraints' => 'No patient data in cloud AI.',
            'non_goals' => 'No realtime collaboration',
            'target_ai_tools' => ['Codex', 'GPT'],
            'export_documents' => ['PROJECT_BRIEF.md', 'REQUIREMENTS.md', 'DESIGN.md', 'SKILL.md', 'CODEX_PROMPT.md'],
            'notes' => 'MVP only',
        ];
    }
}
