@extends('layouts.app', ['title' => 'Project Healthcare Presets'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Apply Healthcare Preset</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">Back to Project</a>
</div>

@if ($project->healthcarePreset)
    <div class="alert alert-info">
        Current preset: <strong>{{ $project->healthcarePreset->name }}</strong>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-body">
            <h2 class="h5">Current Intake Summary</h2>
            <dl class="mb-0">
                <dt>Project Type</dt><dd>{{ $project->type }}</dd>
                <dt>Data Source</dt><dd>{{ $project->intake?->data_source ?: 'TBD' }}</dd>
                <dt>Mode</dt><dd>{{ $project->intake?->read_write_mode ?: 'TBD' }}</dd>
                <dt>Constraints</dt><dd>{{ \Illuminate\Support\Str::limit($project->intake?->constraints ?: 'TBD', 180) }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Available Healthcare Presets</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Preset</th><th>Rules</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    @foreach ($presets as $preset)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $preset->name }}</div>
                                <div class="text-secondary">{{ $preset->description }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-primary">Healthcare</span>
                                <span class="badge text-bg-success">{{ $preset->default_read_write_mode }}</span>
                                <span class="badge text-bg-info">Clinical UI</span>
                                @if ($preset->slug === 'hosxp-sql-report')
                                    <span class="badge text-bg-danger">SELECT-only</span>
                                @endif
                            </td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('presets.preview', [$project, $preset]) }}">Preview</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
