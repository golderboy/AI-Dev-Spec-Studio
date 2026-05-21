@extends('layouts.app', ['title' => 'Edit AI Provider'])

@section('content')
<h1 class="h3 mb-3">Edit AI Provider</h1>
<div class="alert alert-info">
    Phase 4C supports local providers: Ollama Native and OpenAI-compatible Local. Cloud providers remain reserved for Phase 4B.
</div>
<form method="post" action="{{ route('ai-providers.update', $provider) }}" class="card card-body">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="provider_name">Provider Name</label><input class="form-control" id="provider_name" name="provider_name" value="{{ old('provider_name', $provider->provider_name) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="slug">Slug</label><input class="form-control" id="slug" name="slug" value="{{ old('slug', $provider->slug) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="provider_type">Provider Type</label><select class="form-select" id="provider_type" name="provider_type"><option value="openai_compatible" @selected($provider->provider_type === 'openai_compatible')>OpenAI Compatible</option><option value="generic_http" @selected($provider->provider_type === 'generic_http')>Generic HTTP Chat Completion</option><option value="ollama_native" @selected($provider->provider_type === 'ollama_native')>Ollama Native</option><option value="openai_compatible_local" @selected($provider->provider_type === 'openai_compatible_local')>OpenAI-compatible Local</option></select></div>
        <div class="col-md-6"><label class="form-label" for="api_base_url">API Base URL</label><input class="form-control" id="api_base_url" name="api_base_url" value="{{ old('api_base_url', $provider->api_base_url) }}"></div>
        <div class="col-md-6"><label class="form-label" for="api_key_env_name">API Key Env Name</label><input class="form-control" id="api_key_env_name" name="api_key_env_name" value="{{ old('api_key_env_name', $provider->api_key_env_name) }}"><div class="form-text">Leave empty for Ollama local. Use env variable name only for cloud Phase 4B providers.</div></div>
        <div class="col-md-6"><label class="form-label" for="default_model">Default Model</label><input class="form-control" id="default_model" name="default_model" value="{{ old('default_model', $provider->default_model) }}"></div>
        <div class="col-md-3"><label class="form-label" for="default_temperature">Temperature</label><input class="form-control" id="default_temperature" name="default_temperature" type="number" min="0" max="2" step="0.1" value="{{ old('default_temperature', $provider->default_temperature) }}"></div>
        <div class="col-md-3"><label class="form-label" for="timeout_seconds">Timeout Seconds</label><input class="form-control" id="timeout_seconds" name="timeout_seconds" type="number" min="5" max="180" value="{{ old('timeout_seconds', $provider->timeout_seconds) }}"></div>
        <div class="col-12"><label class="form-label" for="notes">Notes</label><textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $provider->notes) }}</textarea></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" id="is_active" name="is_active" value="1" type="checkbox" @checked(old('is_active', $provider->is_active))><label class="form-check-label" for="is_active">Active</label></div></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Save Settings</button><a class="btn btn-outline-secondary" href="{{ route('ai-providers.index') }}">Cancel</a></div>
</form>
@endsection
