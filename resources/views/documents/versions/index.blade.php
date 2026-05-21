@extends('layouts.app', ['title' => 'Version History'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Version History</h1>
        <div><code>{{ $document->filename }}</code> / {{ $project->name }}</div>
    </div>
    <div class="d-flex gap-2">
        @if ($document->latestVersionNumber() >= 2)
            <a class="btn btn-outline-primary" href="{{ route('documents.versions.compare', [$project, $document, 'from' => $document->latestVersionNumber() - 1, 'to' => $document->latestVersionNumber()]) }}">Compare Latest</a>
        @endif
        <a class="btn btn-outline-secondary" href="{{ route('documents.show', [$project, $document]) }}">Back to Document</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Version</th>
                <th>Created At</th>
                <th>Created By</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($versions as $version)
                <tr>
                    <td>v{{ $version->version_number }}</td>
                    <td>{{ $version->created_at?->format('Y-m-d H:i') }}</td>
                    <td><code>{{ $version->created_by_mode }}</code></td>
                    <td><span class="badge text-bg-secondary">{{ $version->status }}</span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('documents.versions.show', [$project, $document, $version]) }}">View</a>
                        <form class="d-inline" method="post" action="{{ route('documents.versions.restore', [$project, $document, $version]) }}" onsubmit="return confirm('Restore จะสร้าง version ใหม่จาก content นี้และไม่ลบ version เดิม ยืนยันหรือไม่?')">
                            @csrf
                            <input type="hidden" name="confirm_restore" value="1">
                            <button class="btn btn-sm btn-outline-warning" type="submit">Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center text-secondary py-5" colspan="5">ยังไม่มี version history</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
