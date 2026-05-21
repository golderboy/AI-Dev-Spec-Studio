@extends('layouts.app', ['title' => 'AI Profiles'])

@section('content')
<h1 class="h3 mb-3">AI Profiles</h1>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>Name</th><th>Style</th><th>Length</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($profiles as $profile)
            <tr>
                <td>{{ $profile->name }}<div><code>{{ $profile->slug }}</code></div></td>
                <td>{{ $profile->prompt_style }}</td>
                <td>{{ $profile->max_prompt_length ?: '-' }}</td>
                <td><span class="badge {{ $profile->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $profile->is_active ? 'active' : 'inactive' }}</span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('ai-profiles.edit', $profile) }}">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
