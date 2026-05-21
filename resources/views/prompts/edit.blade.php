@extends('layouts.app', ['title' => 'Edit '.$prompt->filename])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Edit Prompt</h1>
        <div><code>{{ $prompt->filename }}</code></div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('prompts.show', [$project, $prompt]) }}">Back</a>
</div>
<form method="post" action="{{ route('prompts.update', [$project, $prompt]) }}">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-body">
                <label class="form-label" for="content">Prompt Content</label>
                <textarea class="form-control code" id="content" name="content" rows="24" required>{{ old('content', $prompt->content) }}</textarea>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-body mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $prompt->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary mt-3" type="submit">Save New Version</button>
            </div>
            <div class="card card-body">
                <div class="fw-semibold mb-2">Preview</div>
                <pre id="preview-content">{{ old('content', $prompt->content) }}</pre>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const content = document.querySelector('#content');
const preview = document.querySelector('#preview-content');
content.addEventListener('input', () => preview.innerText = content.value);
</script>
@endpush
