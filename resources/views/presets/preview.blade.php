@extends('layouts.app', ['title' => 'Preview Preset'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Preview {{ $preset->name }}</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('presets.index', $project) }}">Back</a>
</div>

<div class="alert alert-warning">
    Preview before apply. Default mode appends missing fields only and will not connect to any hospital database.
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card card-body h-100">
            <h2 class="h5">Fields That Will Apply</h2>
            <pre>{{ json_encode($preview['will_apply'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-body h-100">
            <h2 class="h5">Existing Fields That Will Be Skipped</h2>
            <pre>{{ json_encode($preview['will_skip'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
    </div>
</div>

<div class="card card-body mt-3">
    <h2 class="h5">Rule Blocks</h2>
    <div class="row g-3">
        <div class="col-lg-4"><h3 class="h6">Clinical UI Rules</h3><pre>{{ $preview['design_rules'] }}</pre></div>
        <div class="col-lg-4"><h3 class="h6">Healthcare Safety Rules</h3><pre>{{ $preview['skill_rules'] }}</pre></div>
        <div class="col-lg-4"><h3 class="h6">Prompt Rules</h3><pre>{{ $preview['prompt_rules'] }}</pre></div>
    </div>
</div>

<div class="card card-body mt-3">
    <h2 class="h5">Apply Preset</h2>
    <form method="post" action="{{ route('presets.apply', [$project, $preset]) }}">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="apply_mode">Apply Mode</label>
                <select class="form-select" id="apply_mode" name="apply_mode">
                    <option value="append_missing">Append missing fields only</option>
                    <option value="append_existing">Append to existing content</option>
                    <option value="replace_selected">Replace selected fields</option>
                </select>
            </div>
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" id="confirm_apply" name="confirm_apply" value="1" type="checkbox" required>
                    <label class="form-check-label" for="confirm_apply">I reviewed the preset preview and confirm apply.</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-primary">Apply Preset</button>
            </div>
        </div>
    </form>
</div>
@endsection
