@extends('layouts.app', ['title' => 'สร้างโปรเจกต์'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">สร้างโปรเจกต์</h1>
    <a class="btn btn-outline-secondary" href="{{ route('projects.index') }}">กลับ</a>
</div>

<form class="card card-body" method="post" action="{{ route('projects.store') }}">
    @include('projects._form')
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('projects.index') }}">ยกเลิก</a>
    </div>
</form>
@endsection
