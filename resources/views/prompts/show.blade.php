@extends('layouts.app', ['title' => $prompt->filename])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1"><code>{{ $prompt->filename }}</code></h1>
        <div><span class="badge text-bg-info">{{ $prompt->target_ai }}</span> <span class="badge text-bg-secondary">{{ $prompt->prompt_type }}</span> <span class="badge text-bg-light status-badge">{{ $prompt->status }}</span> v{{ $prompt->latestVersionNumber() }}</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" type="button" id="copy-prompt">Copy</button>
        <a class="btn btn-outline-secondary" href="{{ route('prompts.download', [$project, $prompt]) }}">Download</a>
        <a class="btn btn-outline-primary" href="{{ route('prompts.edit', [$project, $prompt]) }}">Edit</a>
        <a class="btn btn-outline-secondary" href="{{ route('prompts.versions.index', [$project, $prompt]) }}">Version History</a>
        @if ($prompt->latestVersionNumber() >= 2)
            <a class="btn btn-outline-secondary" href="{{ route('prompts.versions.compare', [$project, $prompt, 'from' => $prompt->latestVersionNumber() - 1, 'to' => $prompt->latestVersionNumber()]) }}">Compare</a>
        @endif
        <a class="btn btn-outline-secondary" href="{{ route('reviews.index', [$project, 'reviewable_type' => \App\Models\GeneratedPrompt::class]) }}">Reviews</a>
        <a class="btn btn-outline-secondary" href="{{ route('prompts.index', $project) }}">Back</a>
    </div>
</div>
<div class="card card-body mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Review Notes</h2>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('reviews.index', $project) }}">Add Review Note</a>
    </div>
    @forelse ($reviewNotes as $note)
        <div class="border-top py-2">
            <div class="fw-semibold">{{ $note->title }} <span class="badge text-bg-light status-badge">{{ $note->severity }}</span> <span class="badge text-bg-light status-badge">{{ $note->status }}</span></div>
            <div class="text-secondary">{{ $note->content }}</div>
        </div>
    @empty
        <div class="text-secondary">No review notes for this prompt.</div>
    @endforelse
</div>
<pre id="prompt-content">{{ $prompt->content }}</pre>
<div class="small text-secondary mt-2" id="copy-status"></div>
@endsection

@push('scripts')
<script>
document.querySelector('#copy-prompt').addEventListener('click', async () => {
    await navigator.clipboard.writeText(document.querySelector('#prompt-content').innerText);
    document.querySelector('#copy-status').innerText = 'คัดลอกแล้ว';
});
</script>
@endpush
