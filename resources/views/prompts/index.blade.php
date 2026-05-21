@extends('layouts.app', ['title' => 'Prompt Factory'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $project->name }}</h1>
        <div class="text-secondary">Phase 3: Prompt Factory / {{ $project->type }}</div>
        <div class="mt-1">Quality Gate: <span class="badge {{ ($qualityScore ?? 0) >= 80 ? 'text-bg-success' : 'text-bg-warning' }}">{{ $qualityScore === null ? 'Not checked' : $qualityScore.'%' }}</span></div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('prompt-templates.index') }}">Templates</a>
        <a class="btn btn-outline-secondary" href="{{ route('ai-profiles.index') }}">AI Profiles</a>
        <a class="btn btn-outline-primary" href="{{ route('documents.zip', $project) }}">Export ZIP</a>
    </div>
</div>

<div class="card card-body mb-4">
    <h2 class="h5">Generate Prompt</h2>
    <form method="post" action="{{ route('prompts.generate', $project) }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="prompt_type">Prompt Type</label>
                <select class="form-select" id="prompt_type" name="prompt_type" required>
                    @foreach ($templates as $template)
                        <option value="{{ $template->prompt_type }}">{{ $template->filename }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="ai_profile_id">Target AI</label>
                <select class="form-select" id="ai_profile_id" name="ai_profile_id" required>
                    @foreach ($profiles as $profile)
                        <option value="{{ $profile->id }}">{{ $profile->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="current_phase">Current Phase</label>
                <input class="form-control" id="current_phase" name="current_phase" value="Phase 3">
            </div>
            <div class="col-12">
                <div class="form-label">Source Documents</div>
                @foreach (['PROJECT_BRIEF.md', 'REQUIREMENTS.md', 'DESIGN.md', 'SKILL.md', 'WORKFLOW.md'] as $doc)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="source_{{ $loop->index }}" name="source_documents[]" value="{{ $doc }}" checked>
                        <label class="form-check-label code" for="source_{{ $loop->index }}">{{ $doc }}</label>
                    </div>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary mt-3" type="submit">Generate</button>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Prompt</th>
                <th>Target AI</th>
                <th>Status</th>
                <th>Version</th>
                <th>Last Generated</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($prompts as $prompt)
                <tr>
                    <td><code>{{ $prompt->filename }}</code><div class="text-secondary">{{ $prompt->prompt_type }}</div></td>
                    <td><span class="badge text-bg-info">{{ $prompt->target_ai }}</span></td>
                    <td><span class="badge {{ $prompt->status === 'Ready' ? 'text-bg-success' : ($prompt->status === 'Need Review' ? 'text-bg-warning' : 'text-bg-secondary') }}">{{ $prompt->status }}</span></td>
                    <td>v{{ $prompt->latestVersionNumber() }}</td>
                    <td>{{ $prompt->generated_at?->format('Y-m-d H:i') }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('prompts.show', [$project, $prompt]) }}">View/Edit</a>
                        <button class="btn btn-sm btn-outline-secondary copy-button" type="button" data-content="{{ e($prompt->content) }}">Copy</button>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('prompts.download', [$project, $prompt]) }}">Download</a>
                    </td>
                </tr>
            @empty
                <tr><td class="text-center text-secondary py-5" colspan="6">ยังไม่มี prompt กด Generate เพื่อสร้างจาก template</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="small text-secondary mt-2" id="copy-status"></div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.copy-button').forEach((button) => {
    button.addEventListener('click', async () => {
        await navigator.clipboard.writeText(button.dataset.content);
        document.querySelector('#copy-status').innerText = 'คัดลอกแล้ว';
    });
});
</script>
@endpush
