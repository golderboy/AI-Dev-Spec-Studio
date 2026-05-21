@extends('layouts.app', ['title' => 'Compare - '.$title])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Version Compare</h1>
        <div class="text-secondary">{{ $title }}</div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ $backRoute }}">Back</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Version {{ $comparison['from']->version_number }} · {{ $comparison['from']->status }}</div>
            <div class="card-body"><pre class="mb-0">{{ $comparison['from']->content }}</pre></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Version {{ $comparison['to']->version_number }} · {{ $comparison['to']->status }}</div>
            <div class="card-body"><pre class="mb-0">{{ $comparison['to']->content }}</pre></div>
        </div>
    </div>
</div>
@endsection
