@extends('layouts.app', ['title' => 'Reviews - '.$project->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Review Notes</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('workflow.show', $project) }}">Workflow</a>
</div>

<div class="card card-body mb-3">
    <form class="row g-2">
        <div class="col-md-3">
            <select class="form-select" name="status">
                <option value="">All status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="severity">
                <option value="">All severity</option>
                @foreach ($severities as $severity)
                    <option value="{{ $severity }}" @selected(request('severity') === $severity)>{{ $severity }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="source_type">
                <option value="">All source</option>
                @foreach ($sourceTypes as $sourceType)
                    <option value="{{ $sourceType }}" @selected(request('source_type') === $sourceType)>{{ $sourceType }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-outline-primary w-100" type="submit">Filter</button></div>
    </form>
</div>

<div class="card card-body mb-3">
    <h2 class="h5">Add Review Note</h2>
    <form method="post" action="{{ route('reviews.store', $project) }}" class="row g-3">
        @csrf
        <div class="col-lg-6"><input class="form-control" name="title" placeholder="Title" required></div>
        <div class="col-lg-3">
            <select class="form-select" name="severity">
                @foreach ($severities as $severity)
                    <option value="{{ $severity }}" @selected($severity === 'medium')>{{ $severity }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-3">
            <select class="form-select" name="status">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($status === 'open')>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-6">
            <select class="form-select" name="reviewable_target">
                <option value="">Project</option>
                @foreach ($phases as $phase)
                    <option value="phase:{{ $phase->id }}">Phase: {{ $phase->phase_name }}</option>
                @endforeach
                @foreach ($documents as $document)
                    <option value="document:{{ $document->id }}">Document: {{ $document->filename }}</option>
                @endforeach
                @foreach ($prompts as $prompt)
                    <option value="prompt:{{ $prompt->id }}">Prompt: {{ $prompt->filename }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-3">
            <select class="form-select" name="source_type">
                @foreach ($sourceTypes as $sourceType)
                    <option value="{{ $sourceType }}" @selected($sourceType === 'manual')>{{ $sourceType }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-3"><button class="btn btn-primary w-100" type="submit">Add Note</button></div>
        <div class="col-12"><textarea class="form-control" name="content" rows="3" placeholder="Review detail" required></textarea></div>
    </form>
</div>

<div class="card">
    <div class="list-group list-group-flush">
        @forelse ($notes as $note)
            <div class="list-group-item">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <div class="fw-semibold">{{ $note->title }}</div>
                        <div class="text-secondary">{{ $note->content }}</div>
                        <div class="small text-secondary">{{ class_basename($note->reviewable_type) ?: 'Project' }} #{{ $note->reviewable_id }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge text-bg-light status-badge">{{ $note->severity }}</span>
                        <span class="badge text-bg-light status-badge">{{ $note->status }}</span>
                        <form class="mt-2" method="post" action="{{ route('reviews.status', [$project, $note]) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="resolved">
                            <button class="btn btn-sm btn-outline-success" type="submit">Resolve</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="list-group-item text-secondary">No review notes.</div>
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $notes->links() }}</div>
@endsection
