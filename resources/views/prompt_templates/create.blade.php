@extends('layouts.app', ['title' => 'Create Template'])

@section('content')
<h1 class="h3 mb-3">Create Prompt Template</h1>
<form class="card card-body" method="post" action="{{ route('prompt-templates.store') }}">
    @include('prompt_templates._form')
    <div class="mt-3"><button class="btn btn-primary">บันทึก</button></div>
</form>
@endsection
