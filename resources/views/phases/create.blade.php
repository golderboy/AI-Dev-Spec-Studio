@extends('layouts.app', ['title' => 'Add Phase'])

@section('content')
<h1 class="h3 mb-3">Add Phase</h1>
@include('phases.partials.form', ['action' => route('phases.store', $project), 'method' => 'POST', 'phase' => null])
@endsection
