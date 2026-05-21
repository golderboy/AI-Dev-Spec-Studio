@extends('layouts.app', ['title' => 'AI Workspace'])

@section('content')
@php
    $modeDescriptions = [
        'interview' => 'Ask focused questions for missing requirements.',
        'critic' => 'Review weak points, ambiguity, risks, and missing validation.',
        'blueprint' => 'Plan phases, modules, workflow, data needs, and verification.',
        'generate' => 'Draft Markdown documents from selected project context.',
        'rewrite' => 'Rewrite or optimize requirements, documents, or prompts.',
    ];
    $latest = $project->aiMessages->where('role', 'assistant')->last();
    $latestRunId = $latest ? data_get($latest->metadata, 'ai_run_id') : null;
    $activeSessions = $project->aiSessions->where('status', '!=', 'archived');
@endphp

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $project->name }}</h1>
        <div>
            <span class="badge text-bg-info">PHASE 4A</span>
            <span class="badge text-bg-success">PHASE 4C</span>
            <span class="badge text-bg-secondary">Manual AI Assisted Builder</span>
            <span class="badge text-bg-secondary">Local AI Provider</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('quality.show', $project) }}">Quality</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.index', $project) }}">Documents</a>
        <a class="btn btn-outline-secondary" href="{{ route('prompts.index', $project) }}">Prompts</a>
    </div>
</div>

<div class="alert alert-info">
    Manual AI Mode remains available. Phase 4C can also send the previewed prompt to an active local provider such as Ollama. This page never falls back to OpenAI automatically.
</div>

<div class="row g-3">
    <div class="col-lg-3">
        <form method="post" action="{{ route('ai.preview', $project) }}" id="ai-preview-form">
            @csrf
            <div class="card card-body mb-3">
                <label class="form-label" for="mode">AI Mode</label>
                <select class="form-select" id="mode" name="mode">
                    @foreach ($modes as $mode)
                        <option value="{{ $mode }}" @selected(old('mode') === $mode)>{{ ucfirst($mode) }}</option>
                    @endforeach
                </select>
                <div class="small text-secondary mt-2">
                    @foreach ($modeDescriptions as $mode => $description)
                        <div><strong>{{ ucfirst($mode) }}</strong>: {{ $description }}</div>
                    @endforeach
                </div>

                <label class="form-label mt-3" for="ai_session_id">Session</label>
                <select class="form-select" id="ai_session_id" name="ai_session_id">
                    <option value="">New manual session</option>
                    @foreach ($activeSessions as $session)
                        <option value="{{ $session->id }}" @selected(old('ai_session_id') == $session->id)>{{ $session->title }}</option>
                    @endforeach
                </select>

                <div class="form-label mt-3">Context</div>
                @foreach (['project_brief'=>'Project Brief','intake'=>'Intake Data','requirements'=>'REQUIREMENTS.md','design'=>'DESIGN.md','skill'=>'SKILL.md','workflow'=>'WORKFLOW.md','generated_prompts'=>'Generated Prompts','quality_gate'=>'Quality Gate Result','workflow_summary'=>'Workflow Summary','phase_definitions'=>'Phase Definition','review_notes'=>'Review Notes','export_readiness'=>'Export Readiness Result'] as $key => $label)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="ctx_{{ $key }}" name="context_options[]" value="{{ $key }}" @checked(in_array($key, old('context_options', $contextDefaults), true))>
                        <label class="form-check-label" for="ctx_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="auto_mask" name="auto_mask" value="1" @checked(old('auto_mask', '1'))>
                    <label class="form-check-label" for="auto_mask">Show sensitive data warning</label>
                </div>
            </div>

            <div class="card card-body">
                <label class="form-label" for="new_session_title">New Session</label>
                <input class="form-control mb-2" id="new_session_title" name="title" form="new-session-form" value="{{ old('title', 'Manual AI Session '.now()->format('Y-m-d H:i')) }}" placeholder="Session title">
                <button class="btn btn-outline-primary w-100" type="submit" form="new-session-form">Create Session</button>
            </div>
        </form>

        <form method="post" action="{{ route('ai.sessions.store', $project) }}" id="new-session-form" class="d-none">
            @csrf
            <input type="hidden" name="mode" value="{{ old('mode', 'interview') }}" id="new_session_mode">
        </form>
    </div>

    <div class="col-lg-5">
        <div class="card card-body">
            <label class="form-label" for="user_message">User Message</label>
            <textarea class="form-control" id="user_message" name="user_message" rows="8" form="ai-preview-form">{{ old('user_message') }}</textarea>
            <button class="btn btn-primary mt-3" type="submit" form="ai-preview-form">Preview Prompt</button>
        </div>

        @if (session('ai_preview'))
            <div class="card card-body mt-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h5 mb-0">Prompt Preview</h2>
                    <button class="btn btn-outline-secondary btn-sm" type="button" data-copy-target="manual-ai-prompt">Copy Prompt</button>
                </div>
                @php($mask = session('mask_result'))
                @if ($mask['has_sensitive_data'] ?? false)
                    <div class="alert alert-warning">
                        Sensitive data detected:
                        @foreach ($mask['findings'] as $finding)
                            <span class="badge text-bg-warning">{{ $finding['type'] }}: {{ $finding['count'] }}</span>
                        @endforeach
                        Review or remove sensitive values before using an external AI tool.
                    </div>
                @endif
                <pre class="border rounded p-3 bg-light" id="manual-ai-prompt">{{ session('ai_preview') }}</pre>

                <div class="border rounded p-3 mb-3">
                    <h3 class="h6">Send to Local AI</h3>
                    @if ($localProviders->isNotEmpty())
                        <form method="post" action="{{ route('ai.local-send', $project) }}">
                            @csrf
                            <input type="hidden" name="mode" value="{{ old('mode') }}">
                            <input type="hidden" name="ai_session_id" value="{{ old('ai_session_id') }}">
                            <input type="hidden" name="auto_mask" value="{{ old('auto_mask', '1') }}">
                            @foreach (old('context_options', []) as $contextOption)
                                <input type="hidden" name="context_options[]" value="{{ $contextOption }}">
                            @endforeach
                            <textarea class="d-none" name="prompt_preview">{{ session('ai_preview') }}</textarea>
                            <input type="hidden" name="confirm_send" value="1">
                            <label class="form-label" for="ai_provider_id">Local Provider</label>
                            <select class="form-select mb-2" id="ai_provider_id" name="ai_provider_id" required>
                                @foreach ($localProviders as $provider)
                                    <option value="{{ $provider->id }}" @selected(old('ai_provider_id') == $provider->id)>{{ $provider->provider_name }} — {{ $provider->default_model }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-success" onclick="return confirm('Send this prompt to the selected local AI provider?')">Send to Local AI</button>
                        </form>
                    @else
                        <div class="text-secondary">No active local provider. Enable Ollama Local Native or Ollama OpenAI Compatible in AI Providers.</div>
                    @endif
                </div>

                <form method="post" action="{{ route('ai.manual-response', $project) }}">
                    @csrf
                    <input type="hidden" name="mode" value="{{ old('mode') }}">
                    <input type="hidden" name="ai_session_id" value="{{ old('ai_session_id') }}">
                    <input type="hidden" name="auto_mask" value="{{ old('auto_mask', '1') }}">
                    @foreach (old('context_options', []) as $contextOption)
                        <input type="hidden" name="context_options[]" value="{{ $contextOption }}">
                    @endforeach
                    <textarea class="d-none" name="prompt_preview">{{ session('ai_preview') }}</textarea>
                    <label class="form-label" for="manual_response">Paste AI Response</label>
                    <textarea class="form-control" id="manual_response" name="manual_response" rows="8" required>{{ old('manual_response') }}</textarea>
                    <button class="btn btn-success mt-3">Save Manual AI Response</button>
                </form>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card card-body mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h5 mb-0">AI Response Draft</h2>
                @if ($latest)
                    <button class="btn btn-outline-secondary btn-sm" type="button" data-copy-target="latest-ai-response">Copy</button>
                @endif
            </div>

            @if ($latest)
                <pre class="border rounded p-3 bg-light" id="latest-ai-response">{{ $latest->content }}</pre>
                <form method="post" action="{{ route('ai.apply.note', $project) }}" class="mb-2">
                    @csrf
                    <input type="hidden" name="ai_message_id" value="{{ $latest->id }}">
                    <input type="hidden" name="ai_run_id" value="{{ $latestRunId }}">
                    <textarea class="d-none" name="content">{{ $latest->content }}</textarea>
                    <button class="btn btn-outline-primary w-100">Save as Note</button>
                </form>
                <form method="post" action="{{ route('ai.apply.document', $project) }}" class="mb-2">
                    @csrf
                    <input type="hidden" name="ai_message_id" value="{{ $latest->id }}">
                    <input type="hidden" name="ai_run_id" value="{{ $latestRunId }}">
                    <textarea class="d-none" name="content">{{ $latest->content }}</textarea>
                    <button class="btn btn-outline-primary w-100">Save as New Document Draft</button>
                </form>
                <form method="post" action="{{ route('ai.apply.append-document', $project) }}">
                    @csrf
                    <input type="hidden" name="ai_message_id" value="{{ $latest->id }}">
                    <input type="hidden" name="ai_run_id" value="{{ $latestRunId }}">
                    <textarea class="d-none" name="content">{{ $latest->content }}</textarea>
                    <label class="form-label" for="target_document_id">Append to Document</label>
                    <select class="form-select mb-2" id="target_document_id" name="target_document_id">
                        @foreach ($project->documents as $document)
                            <option value="{{ $document->id }}">{{ $document->filename }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-secondary w-100">Append</button>
                </form>
            @else
                <div class="text-secondary">No pasted AI response yet.</div>
            @endif
        </div>

        <div class="card card-body mb-3">
            <h2 class="h5">Sessions</h2>
            @forelse ($activeSessions as $session)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <div class="fw-semibold">{{ $session->title }}</div>
                        <div class="small text-secondary">{{ $session->session_type ?: $session->mode }}</div>
                    </div>
                    <form method="post" action="{{ route('ai.sessions.archive', [$project, $session]) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Archive</button>
                    </form>
                </div>
            @empty
                <div class="text-secondary">No active sessions.</div>
            @endforelse
        </div>

        <div class="card card-body">
            <h2 class="h5">Conversation History</h2>
            @forelse ($project->aiMessages->sortByDesc('created_at')->take(8) as $message)
                <div class="border-bottom py-2">
                    <span class="badge text-bg-light">{{ $message->role }}</span>
                    <div class="small">{{ \Illuminate\Support\Str::limit($message->content, 160) }}</div>
                </div>
            @empty
                <div class="text-secondary">No conversation yet.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
document.querySelectorAll('[data-copy-target]').forEach((button) => {
    button.addEventListener('click', async () => {
        const target = document.getElementById(button.dataset.copyTarget);
        await navigator.clipboard.writeText(target?.innerText || '');
    });
});

document.getElementById('new-session-form')?.addEventListener('submit', () => {
    document.getElementById('new_session_mode').value = document.getElementById('mode').value;
});
</script>
@endsection
