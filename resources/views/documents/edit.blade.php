@extends('layouts.app', ['title' => 'Edit '.$document->filename])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1"><code>{{ $document->filename }}</code></h1>
        <div class="text-secondary">{{ $document->title }} / {{ $document->type }}</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="{{ route('documents.show', [$project, $document]) }}">Preview</a>
        <a class="btn btn-outline-secondary" href="{{ route('documents.index', $project) }}">Back to Documents</a>
    </div>
</div>

@if ($document->status === 'Ready')
    <div class="alert alert-warning">เอกสารนี้อยู่สถานะ Ready การบันทึกจะสร้าง version ใหม่และควรตรวจทานอีกครั้ง</div>
@endif

<form method="post" action="{{ route('documents.update', [$project, $document]) }}">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-body">
                <label class="form-label" for="content">Markdown Content</label>
                <textarea class="form-control code" id="content" name="content" rows="24" required>{{ old('content', $document->content) }}</textarea>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-body mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $document->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary mt-3" type="submit">Save New Version</button>
                <button class="btn btn-outline-secondary mt-2" type="button" id="copy-markdown">Copy Markdown</button>
            </div>
            <div class="card card-body">
                <div class="fw-semibold mb-2">Preview</div>
                <pre id="preview-content">{{ old('content', $document->content) }}</pre>
            </div>
        </div>
    </div>
</form>
<div class="small text-secondary mt-2" id="copy-status"></div>
@endsection

@push('scripts')
<script>
const content = document.querySelector('#content');
const preview = document.querySelector('#preview-content');
content.addEventListener('input', () => preview.innerText = content.value);
document.querySelector('#copy-markdown').addEventListener('click', async () => {
    await navigator.clipboard.writeText(content.value);
    document.querySelector('#copy-status').innerText = 'คัดลอกแล้ว';
});
</script>
@endpush
