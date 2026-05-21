@extends('layouts.app', ['title' => 'Edit Template'])

@section('content')
<h1 class="h3 mb-3">Edit Prompt Template</h1>
<form class="card card-body" method="post" action="{{ route('prompt-templates.update', $template) }}">
    @method('PUT')
    @include('prompt_templates._form')
    <div class="mt-3"><button class="btn btn-primary">บันทึก</button></div>
</form>
@endsection
