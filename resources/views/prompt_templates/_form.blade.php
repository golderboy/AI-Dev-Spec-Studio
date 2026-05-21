@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" name="name" value="{{ old('name', $template->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="ai_profile_id">Target AI</label>
        <select class="form-select" id="ai_profile_id" name="ai_profile_id">
            <option value="">ไม่ระบุ</option>
            @foreach ($profiles as $profile)
                <option value="{{ $profile->id }}" @selected(old('ai_profile_id', $template->ai_profile_id) == $profile->id)>{{ $profile->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="prompt_type">Prompt Type</label>
        <input class="form-control code" id="prompt_type" name="prompt_type" value="{{ old('prompt_type', $template->prompt_type) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="filename">Filename</label>
        <input class="form-control code" id="filename" name="filename" value="{{ old('filename', $template->filename) }}" required>
    </div>
    <div class="col-12">
        <label class="form-label" for="content">Template Content</label>
        <textarea class="form-control code" id="content" name="content" rows="18" required>{{ old('content', $template->content) }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $template->is_active))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
</div>
