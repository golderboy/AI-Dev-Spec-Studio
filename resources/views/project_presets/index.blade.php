@extends('layouts.app', ['title' => 'Healthcare Presets'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Healthcare Presets</h1>
        <div class="text-secondary">Clinical UI and healthcare safety preset library.</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Preset</th>
                <th>Category</th>
                <th>Project Type</th>
                <th>Mode</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($presets as $preset)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $preset->name }}</div>
                        <div class="text-secondary">{{ $preset->description }}</div>
                        <code>{{ $preset->slug }}</code>
                    </td>
                    <td>{{ $preset->category }}</td>
                    <td>{{ $preset->default_project_type ?: '-' }}</td>
                    <td><span class="badge text-bg-info">{{ $preset->default_read_write_mode ?: 'Read Only' }}</span></td>
                    <td><span class="badge {{ $preset->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $preset->is_active ? 'active' : 'inactive' }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('project-presets.show', $preset) }}">View</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
