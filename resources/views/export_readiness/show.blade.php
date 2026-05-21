@extends('layouts.app', ['title' => 'Export Readiness - '.$project->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Export Readiness</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('workflow.show', $project) }}">Workflow</a>
        <form method="post" action="{{ route('export-readiness.run', $project) }}">
            @csrf
            <button class="btn btn-primary" type="submit">Run Check</button>
        </form>
    </div>
</div>

<div class="card card-body mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="text-secondary">Overall status</div>
            <div class="display-6 text-uppercase">{{ $result['status'] }}</div>
        </div>
        <div class="display-6">{{ $result['score'] }}</div>
    </div>
    <div class="progress mt-3" role="progressbar" aria-label="Readiness score">
        <div class="progress-bar" style="width: {{ $result['score'] }}%">{{ $result['score'] }}</div>
    </div>
</div>

<div class="card">
    <div class="list-group list-group-flush">
        @foreach ($result['items'] as $item)
            <div class="list-group-item d-flex justify-content-between gap-3">
                <div>
                    <div class="fw-semibold">{{ $item['key'] }}</div>
                    <div class="text-secondary">{{ $item['message'] }}</div>
                </div>
                <div class="text-end">
                    <span class="badge text-bg-light status-badge">{{ $item['status'] }}</span>
                    <span class="badge text-bg-light status-badge">{{ $item['severity'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="d-flex gap-2 mt-3">
    <a class="btn btn-outline-primary" href="{{ route('quality.show', $project) }}">Quality Gate</a>
    <a class="btn btn-outline-primary" href="{{ route('documents.index', $project) }}">Documents</a>
    <a class="btn btn-outline-primary" href="{{ route('prompts.index', $project) }}">Prompts</a>
    <a class="btn btn-outline-primary" href="{{ route('review-summary.show', $project) }}">Review Summary</a>
</div>
@endsection
