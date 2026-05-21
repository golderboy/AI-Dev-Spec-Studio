@extends('layouts.app', ['title' => $note->title ?: 'Note'])

@section('content')
<div class="d-flex justify-content-between"><h1 class="h3">{{ $note->title ?: 'Note' }}</h1><a class="btn btn-outline-secondary" href="{{ route('notes.index', $project) }}">Back</a></div>
<pre>{{ $note->content }}</pre>
@endsection
