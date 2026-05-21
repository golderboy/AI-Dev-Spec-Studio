@extends('layouts.app', ['title' => 'AI Providers'])

@section('content')
<h1 class="h3 mb-3">AI Providers</h1>
<div class="alert alert-info">
    Phase 4C enables local AI providers only. Test Connection and List Local Models are allowed for local providers such as Ollama. Cloud/OpenAI fallback is not automatic.
</div>
@if (session('local_models'))
    <div class="alert alert-secondary">
        <strong>{{ session('local_models.provider') }} models:</strong>
        @forelse (session('local_models.models') as $model)
            <span class="badge text-bg-light">{{ $model }}</span>
        @empty
            <span class="text-secondary">No models returned.</span>
        @endforelse
    </div>
@endif
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>Provider</th><th>Type</th><th>Model</th><th>Env Key</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($providers as $provider)
            <tr>
                <td>{{ $provider->provider_name }}<div><code>{{ $provider->slug }}</code></div></td>
                <td><code>{{ $provider->provider_type }}</code></td>
                <td>{{ $provider->default_model ?: '-' }}</td>
                <td><code>{{ $provider->api_key_env_name ?: '-' }}</code></td>
                <td><span class="badge {{ $provider->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $provider->is_active ? 'active' : 'inactive' }}</span></td>
                <td class="text-end">
                    @if (in_array($provider->provider_type, ['ollama_native', 'openai_compatible_local'], true))
                        <form class="d-inline" method="post" action="{{ route('ai-providers.test', $provider) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Test Connection</button></form>
                        <form class="d-inline" method="post" action="{{ route('ai-providers.models', $provider) }}">@csrf<button class="btn btn-sm btn-outline-secondary">List Local Models</button></form>
                    @else
                        <span class="badge text-bg-warning">Phase 4B</span>
                    @endif
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('ai-providers.edit', $provider) }}">Edit</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
