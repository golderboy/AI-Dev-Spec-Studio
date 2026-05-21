@extends('layouts.app', ['title' => 'Review Summary - '.$project->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Review Summary</h1>
        <div class="text-secondary">{{ $project->name }}</div>
    </div>
    <form method="post" action="{{ route('review-summary.generate', $project) }}">
        @csrf
        <button class="btn btn-primary" type="submit">Generate Summary</button>
    </form>
</div>

@isset($generated)
    <div class="alert alert-success">สร้าง Review Summary ล่าสุดแล้ว</div>
@endisset

<pre>{{ $summary }}</pre>
@endsection
