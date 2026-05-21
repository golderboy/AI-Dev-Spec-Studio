@extends('layouts.app', ['title' => 'Prompt Versions'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Prompt Version History</h1>
        <div><code>{{ $prompt->filename }}</code></div>
    </div>
    <div class="d-flex gap-2">
        @if ($prompt->latestVersionNumber() >= 2)
            <a class="btn btn-outline-primary" href="{{ route('prompts.versions.compare', [$project, $prompt, 'from' => $prompt->latestVersionNumber() - 1, 'to' => $prompt->latestVersionNumber()]) }}">Compare Latest</a>
        @endif
        <a class="btn btn-outline-secondary" href="{{ route('prompts.show', [$project, $prompt]) }}">Back</a>
    </div>
</div>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>Version</th><th>Created</th><th>Mode</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($versions as $version)
            <tr>
                <td>v{{ $version->version_number }}</td>
                <td>{{ $version->created_at?->format('Y-m-d H:i') }}</td>
                <td><code>{{ $version->created_by_mode }}</code></td>
                <td><span class="badge text-bg-secondary">{{ $version->status }}</span></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('prompts.versions.show', [$project, $prompt, $version]) }}">View</a>
                    <form class="d-inline" method="post" action="{{ route('prompts.versions.restore', [$project, $prompt, $version]) }}" onsubmit="return confirm('Restore จะสร้าง version ใหม่และไม่ลบ version เดิม ยืนยันหรือไม่?')">
                        @csrf
                        <input type="hidden" name="confirm_restore" value="1">
                        <button class="btn btn-sm btn-outline-warning" type="submit">Restore</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
