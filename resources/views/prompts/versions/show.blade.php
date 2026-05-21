@extends('layouts.app', ['title' => 'Prompt Version'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $generatedPrompt->filename }} v{{ $version->version_number }}</h1>
        <div class="text-secondary">{{ $version->created_by_mode }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('prompts.versions.index', [$project, $generatedPrompt]) }}">Back</a>
</div>
<pre>{{ $version->content }}</pre>
@endsection
