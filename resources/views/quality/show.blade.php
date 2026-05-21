@extends('layouts.app', ['title' => 'Quality Gate'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Quality Gate</h1>
        <div class="text-secondary">{{ $project->name }} / readiness {{ $score }}%</div>
    </div>
    <div class="d-flex gap-2">
        <form method="post" action="{{ route('quality.run', $project) }}">
            @csrf
            <button class="btn btn-primary" type="submit">Run Quality Check</button>
        </form>
        <a class="btn btn-outline-secondary" href="{{ route('intake.edit', $project) }}">Go to Intake</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.index', $project) }}">Go to Documents</a>
    </div>
</div>

<div class="card card-body mb-3">
    <label class="form-label" for="readiness">Overall Readiness Score</label>
    <div class="progress" id="readiness" role="progressbar" aria-label="Overall readiness" aria-valuenow="{{ $score }}" aria-valuemin="0" aria-valuemax="100" style="height: 28px">
        <div class="progress-bar {{ $score >= 80 ? 'bg-success' : ($score >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}" style="width: {{ $score }}%">{{ $score }}%</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Checklist</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Item</th>
                        <th>Status</th>
                        <th>Message</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($checks as $check)
                        <tr>
                            <td>{{ $check['checklist_label'] }}</td>
                            <td>
                                <span class="badge {{ $check['status'] === 'pass' ? 'text-bg-success' : ($check['status'] === 'warning' ? 'text-bg-warning' : 'text-bg-danger') }}">{{ $check['status'] }}</span>
                            </td>
                            <td>{{ $check['message'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-body mb-3">
            <h2 class="h5">Missing Information</h2>
            @forelse ($missing as $item)
                <div class="border-bottom py-2">
                    <span class="badge {{ $item['status'] === 'warning' ? 'text-bg-warning' : 'text-bg-danger' }}">{{ $item['status'] }}</span>
                    <div class="fw-semibold">{{ $item['checklist_label'] }}</div>
                    <div class="text-secondary">{{ $item['message'] }}</div>
                </div>
            @empty
                <div class="text-secondary">ไม่พบข้อมูลที่ขาด</div>
            @endforelse
        </div>
        <div class="card card-body">
            <h2 class="h5">Critical Issues</h2>
            @php($critical = collect($missing)->where('severity', 'critical'))
            @forelse ($critical as $item)
                <div class="text-danger mb-2">{{ $item['message'] }}</div>
            @empty
                <div class="text-secondary">ไม่มี critical issue</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
