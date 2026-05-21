@extends('layouts.app', ['title' => 'Edit AI Profile'])

@section('content')
<h1 class="h3 mb-3">Edit AI Profile</h1>
<form class="card card-body" method="post" action="{{ route('ai-profiles.update', $profile) }}">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', $profile->name) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="slug">Slug</label><input class="form-control code" id="slug" name="slug" value="{{ old('slug', $profile->slug) }}" required></div>
        <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $profile->description) }}</textarea></div>
        <div class="col-md-6"><label class="form-label" for="prompt_style">Prompt Style</label><input class="form-control" id="prompt_style" name="prompt_style" value="{{ old('prompt_style', $profile->prompt_style) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="max_prompt_length">Max Prompt Length</label><input class="form-control" id="max_prompt_length" name="max_prompt_length" type="number" min="1" value="{{ old('max_prompt_length', $profile->max_prompt_length) }}"></div>
        <div class="col-md-6"><label class="form-label" for="default_output_format">Default Output Format</label><input class="form-control" id="default_output_format" name="default_output_format" value="{{ old('default_output_format', $profile->default_output_format) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="sort_order">Sort Order</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $profile->sort_order) }}" required></div>
        @foreach (['supports_long_context' => 'Supports long context', 'supports_code_execution' => 'Supports code execution', 'supports_file_context' => 'Supports file context', 'requires_short_instruction' => 'Requires short instruction', 'is_active' => 'Active'] as $field => $label)
            <div class="col-md-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="{{ $field }}" name="{{ $field }}" value="1" @checked(old($field, $profile->{$field}))>
                    <label class="form-check-label" for="{{ $field }}">{{ $label }}</label>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-3"><button class="btn btn-primary">บันทึก</button></div>
</form>
@endsection
