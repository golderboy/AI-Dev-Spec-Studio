@extends('layouts.app', ['title' => 'Project Notes'])

@section('content')
<h1 class="h3 mb-3">Project Notes</h1>
<div class="card"><table class="table mb-0"><tbody>@forelse($notes as $note)<tr><td><a href="{{ route('notes.show', [$project, $note]) }}">{{ $note->title ?: 'Untitled note' }}</a><div class="text-secondary">{{ $note->created_at?->format('Y-m-d H:i') }}</div></td></tr>@empty<tr><td class="text-center text-secondary py-5">ยังไม่มี note</td></tr>@endforelse</tbody></table></div>
@endsection
