@extends('layouts.app', ['title' => 'Version '.$version->version_number])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1"><code>{{ $document->filename }}</code> v{{ $version->version_number }}</h1>
        <div class="text-secondary">{{ $version->created_by_mode }} / {{ $version->created_at?->format('Y-m-d H:i') }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('documents.versions.index', [$project, $document]) }}">Back to Versions</a>
</div>

<pre>{{ $version->content }}</pre>
@endsection
