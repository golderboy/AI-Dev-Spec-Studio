@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">ชื่อโปรเจกต์</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $project->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="slug">Project Slug</label>
        <input class="form-control code" id="slug" name="slug" value="{{ old('slug', $project->slug) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="type">ประเภทโปรเจกต์</label>
        <select class="form-select" id="type" name="type" required>
            @foreach ($types as $type)
                <option value="{{ $type }}" @selected(old('type', $project->type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="status">สถานะ</label>
        <select class="form-select" id="status" name="status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $project->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="summary">สรุปโปรเจกต์</label>
        <textarea class="form-control" id="summary" name="summary" rows="4">{{ old('summary', $project->summary) }}</textarea>
    </div>
</div>

@push('scripts')
<script>
const nameInput = document.querySelector('#name');
const slugInput = document.querySelector('#slug');
if (nameInput && slugInput && !slugInput.value) {
    nameInput.addEventListener('change', async () => {
        const response = await fetch(`/projects/slug/${encodeURIComponent(nameInput.value)}`);
        const payload = await response.json();
        slugInput.value = payload.slug;
    });
}
</script>
@endpush
