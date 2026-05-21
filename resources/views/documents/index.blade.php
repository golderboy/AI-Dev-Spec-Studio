@extends('layouts.app', ['title' => 'Document Builder'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $project->name }}</h1>
        <div class="text-secondary">Phase 2: Document Builder / <code>{{ $project->slug }}</code></div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="{{ route('quality.show', $project) }}">Run Quality Check</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.zip', $project) }}">Export ZIP</a>
        <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">Project</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Document</th>
                <th>Type</th>
                <th>Status</th>
                <th>Version</th>
                <th>Last Updated</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($project->documents as $document)
                <tr>
                    <td><code>{{ $document->filename }}</code><div class="text-secondary">{{ $document->title }}</div></td>
                    <td><code>{{ $document->type }}</code></td>
                    <td><span class="badge {{ in_array($document->status, ['Ready'], true) ? 'text-bg-success' : (in_array($document->status, ['Need Review'], true) ? 'text-bg-warning' : 'text-bg-secondary') }}">{{ $document->status }}</span></td>
                    <td>v{{ $document->latestVersionNumber() }}</td>
                    <td>{{ $document->updated_at?->format('Y-m-d H:i') }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('documents.show', [$project, $document]) }}" aria-label="View {{ $document->filename }}">View</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('documents.edit', [$project, $document]) }}" aria-label="Edit {{ $document->filename }}">Edit</a>
                            <form method="post" action="{{ route('documents.regenerate', [$project, $document]) }}" onsubmit="return confirm('Regenerate จะสร้าง version ใหม่และไม่ลบ version เดิม ยืนยันหรือไม่?')">
                                @csrf
                                <input type="hidden" name="confirm_regenerate" value="1">
                                <button class="btn btn-sm btn-outline-warning" type="submit" aria-label="Regenerate {{ $document->filename }}">Regenerate</button>
                            </form>
                            <button class="btn btn-sm btn-outline-secondary copy-button" type="button" data-content="{{ e($document->content) }}" aria-label="Copy {{ $document->filename }}">Copy</button>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('documents.download', [$project, $document]) }}" aria-label="Download {{ $document->filename }}">Download</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center text-secondary py-5" colspan="6">ยังไม่มีเอกสาร กด Generate Markdown จากหน้า Project ก่อน</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="small text-secondary mt-2" id="copy-status"></div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.copy-button').forEach((button) => {
    button.addEventListener('click', async () => {
        await navigator.clipboard.writeText(button.dataset.content);
        document.querySelector('#copy-status').innerText = 'คัดลอกแล้ว';
    });
});
</script>
@endpush
