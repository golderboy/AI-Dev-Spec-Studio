@extends('layouts.app', ['title' => $document->filename])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1"><code>{{ $document->filename }}</code></h1>
        <div class="text-secondary">{{ $project->name }} / generated {{ $document->generated_at?->format('Y-m-d H:i') }}</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" type="button" id="copy-document">Copy</button>
        <a class="btn btn-outline-primary" href="{{ route('documents.edit', [$project, $document]) }}">Edit</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.versions.index', [$project, $document]) }}">Versions</a>
        @if ($document->latestVersionNumber() >= 2)
            <a class="btn btn-outline-secondary" href="{{ route('documents.versions.compare', [$project, $document, 'from' => $document->latestVersionNumber() - 1, 'to' => $document->latestVersionNumber()]) }}">Compare</a>
        @endif
        <a class="btn btn-outline-secondary" href="{{ route('reviews.index', [$project, 'reviewable_type' => \App\Models\Document::class]) }}">Reviews</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.download', [$project, $document]) }}">Download</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.index', $project) }}">กลับ</a>
    </div>
</div>

<div class="card card-body mb-3">
    <div class="row g-3 align-items-end">
        <div class="col-md-6">
            <div class="form-label">Document Status</div>
            <span class="badge text-bg-secondary">{{ $document->status }}</span>
        </div>
        <div class="col-md-6">
            <form class="d-flex gap-2" method="post" action="{{ route('documents.status', [$project, $document]) }}">
                @csrf
                @method('PATCH')
                <label class="visually-hidden" for="status">Change status</label>
                <select class="form-select" id="status" name="status">
                    @foreach (\App\Models\Document::MANUAL_STATUSES as $status)
                        <option value="{{ $status }}" @selected($document->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary" type="submit">Update</button>
            </form>
        </div>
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
        <div class="text-secondary">No review notes for this document.</div>
    @endforelse
</div>

<pre id="document-content">{{ $document->content }}</pre>
<div class="small text-secondary mt-2" id="copy-status"></div>
@endsection

@push('scripts')
<script>
document.querySelector('#copy-document').addEventListener('click', async () => {
    await navigator.clipboard.writeText(document.querySelector('#document-content').innerText);
    document.querySelector('#copy-status').innerText = 'คัดลอกแล้ว';
});
</script>
@endpush
