@extends('layouts.app', ['title' => $preset->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $preset->name }}</h1>
        <div><code>{{ $preset->slug }}</code> <span class="badge text-bg-info">{{ $preset->category }}</span></div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('project-presets.index') }}">Back</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card card-body h-100">
            <h2 class="h5">Intake Defaults</h2>
            <dl class="mb-0">
                <dt>Project Type</dt><dd>{{ $preset->default_project_type }}</dd>
                <dt>Read/Write Mode</dt><dd>{{ $preset->default_read_write_mode }}</dd>
            </dl>
            <pre class="mt-3">{{ json_encode($preset->default_intake_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-body h-100">
            <h2 class="h5">Badges</h2>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge text-bg-primary">Healthcare Preset</span>
                <span class="badge text-bg-success">Read-only</span>
                <span class="badge text-bg-warning">Sensitive Data Warning</span>
                @if ($preset->slug === 'hosxp-sql-report')
                    <span class="badge text-bg-danger">SELECT-only</span>
                @endif
                <span class="badge text-bg-info">Clinical UI Enabled</span>
            </div>
        </div>
    </div>
</div>

<div class="card card-body mt-3">
    <h2 class="h5">Rules Preview</h2>
    <div class="row g-3">
        <div class="col-lg-4"><h3 class="h6">Design</h3><pre>{{ $preset->default_design_rules }}</pre></div>
        <div class="col-lg-4"><h3 class="h6">Skill</h3><pre>{{ $preset->default_skill_rules }}</pre></div>
        <div class="col-lg-4"><h3 class="h6">Prompt</h3><pre>{{ $preset->default_prompt_rules }}</pre></div>
    </div>
</div>
@endsection
