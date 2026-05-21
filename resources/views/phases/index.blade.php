@extends('layouts.app', ['title' => 'Phases - '.$project->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Phase Definitions</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('workflow.show', $project) }}">Workflow</a>
        <a class="btn btn-primary" href="{{ route('phases.create', $project) }}">Add Phase</a>
    </div>
</div>

<div class="row g-3">
    @foreach ($phaseSummary as $summary)
        <div class="col-lg-6">
            <div class="card card-body h-100">
                <div class="d-flex justify-content-between">
                    <h2 class="h5">{{ $summary['phase']->phase_name }}</h2>
                    <span class="badge text-bg-light status-badge">{{ $summary['phase']->status }}</span>
                </div>
                <p class="text-secondary">{{ $summary['phase']->description }}</p>
                <div class="progress mb-3" role="progressbar" aria-label="Completion">
                    <div class="progress-bar" style="width: {{ $summary['completion'] }}%">{{ $summary['completion'] }}%</div>
                </div>
                <div class="text-secondary mb-3">DoD items: {{ $summary['phase']->checklistItems->count() }}</div>
                <a class="btn btn-outline-primary" href="{{ route('phases.edit', [$project, $summary['phase']]) }}">Edit</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
