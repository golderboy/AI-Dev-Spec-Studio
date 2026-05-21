@extends('layouts.app', ['title' => 'Prompt Templates'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Prompt Templates</h1>
    <a class="btn btn-primary" href="{{ route('prompt-templates.create') }}">สร้าง Template</a>
</div>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>Name</th><th>Target AI</th><th>Prompt Type</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($templates as $template)
            <tr>
                <td>{{ $template->name }}<div><code>{{ $template->filename }}</code></div></td>
                <td>{{ $template->aiProfile?->name ?: '-' }}</td>
                <td><code>{{ $template->prompt_type }}</code></td>
                <td><span class="badge {{ $template->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $template->is_active ? 'active' : 'inactive' }}</span></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('prompt-templates.edit', $template) }}">Edit</a>
                    <form class="d-inline" method="post" action="{{ route('prompt-templates.destroy', $template) }}" onsubmit="return confirm('ปิด template นี้?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Disable</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
