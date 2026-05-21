@extends('layouts.app', ['title' => 'Workflow - '.$project->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Workflow Board</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">Project</a>
        <a class="btn btn-outline-primary" href="{{ route('phases.index', $project) }}">Phases</a>
        <a class="btn btn-outline-primary" href="{{ route('reviews.index', $project) }}">Reviews</a>
        <a class="btn btn-primary" href="{{ route('export-readiness.show', $project) }}">Export Readiness</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-4">
        <div class="card card-body h-100">
            <h2 class="h5">Current State</h2>
            <div class="display-6">{{ $currentState?->name ?? 'Intake' }}</div>
            <form class="mt-3" method="post" action="{{ route('workflow.state', $project) }}">
                @csrf
                @method('PATCH')
                <label class="form-label" for="workflow_state_id">Change state</label>
                <select class="form-select mb-2" id="workflow_state_id" name="workflow_state_id">
                    @foreach ($states as $state)
                        <option value="{{ $state->id }}" @selected($currentState?->id === $state->id)>{{ $state->name }}</option>
                    @endforeach
                </select>
                <textarea class="form-control mb-2" name="note" rows="2" placeholder="Change note"></textarea>
                <button class="btn btn-primary w-100" type="submit">Update State</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-body h-100">
            <h2 class="h5">Readiness</h2>
            <div class="display-6 text-uppercase">{{ $readiness['status'] }}</div>
            <div class="progress my-3" role="progressbar" aria-label="Readiness score">
                <div class="progress-bar" style="width: {{ $readiness['score'] }}%">{{ $readiness['score'] }}</div>
            </div>
            <form method="post" action="{{ route('export-readiness.run', $project) }}">
                @csrf
                <button class="btn btn-outline-primary w-100" type="submit">Run Export Readiness</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-body h-100">
            <h2 class="h5">Open Reviews</h2>
            <div class="display-6">{{ $project->reviewNotes->whereIn('status', ['open', 'in_progress'])->count() }}</div>
            <div class="text-secondary">Critical/High: {{ $project->reviewNotes->whereIn('status', ['open', 'in_progress'])->whereIn('severity', ['critical', 'high'])->count() }}</div>
            <a class="btn btn-outline-primary mt-3" href="{{ route('reviews.index', $project) }}">Open Review Notes</a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Phase Progress</div>
            <div class="list-group list-group-flush">
                @foreach ($phaseSummary as $summary)
                    <a class="list-group-item list-group-item-action" href="{{ route('phases.edit', [$project, $summary['phase']]) }}">
                        <div class="d-flex justify-content-between">
                            <span>{{ $summary['phase']->phase_name }}</span>
                            <span class="badge text-bg-light status-badge">{{ $summary['phase']->status }}</span>
                        </div>
                        <div class="progress mt-2" role="progressbar" aria-label="Phase completion">
                            <div class="progress-bar" style="width: {{ $summary['completion'] }}%">{{ $summary['completion'] }}%</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Workflow History</div>
            <div class="list-group list-group-flush">
                @forelse ($project->workflowHistories as $history)
                    <div class="list-group-item">
                        <div>{{ $history->fromState?->name ?? 'None' }} → {{ $history->toState?->name }}</div>
                        <div class="text-secondary small">{{ $history->changed_at?->format('Y-m-d H:i') }} {{ $history->note }}</div>
                    </div>
                @empty
                    <div class="list-group-item text-secondary">No workflow history yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
