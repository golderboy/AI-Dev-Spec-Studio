@extends('layouts.app', ['title' => 'แก้ไขโปรเจกต์'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">แก้ไขโปรเจกต์</h1>
    <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">กลับ</a>
</div>

<form class="card card-body" method="post" action="{{ route('projects.update', $project) }}">
    @method('PUT')
    @include('projects._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">ยกเลิก</a>
    </div>
</form>
@endsection
