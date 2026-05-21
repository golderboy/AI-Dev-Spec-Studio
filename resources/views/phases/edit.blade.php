@extends('layouts.app', ['title' => 'Edit Phase'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <h1 class="h3 mb-0">Edit Phase</h1>
    <a class="btn btn-outline-secondary" href="{{ route('phases.index', $project) }}">Back</a>
</div>

@include('phases.partials.form', ['action' => route('phases.update', [$project, $phase]), 'method' => 'PUT'])

<div class="card mt-4">
    <div class="card-header bg-white fw-semibold">Definition of Done Checklist</div>
    <div class="card-body">
        <form class="row g-2 mb-3" method="post" action="{{ route('phases.checklist.store', [$project, $phase]) }}">
            @csrf
            <div class="col-lg-5"><input class="form-control" name="item_label" placeholder="Checklist item" required></div>
            <div class="col-lg-2">
                <select class="form-select" name="status">
                    @foreach (\App\Models\PhaseChecklistItem::STATUSES as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 form-check d-flex align-items-center ps-4"><input class="form-check-input me-2" type="checkbox" name="is_required" value="1" checked id="is_required"><label class="form-check-label" for="is_required">Required</label></div>
            <div class="col-lg-3"><button class="btn btn-primary w-100" type="submit">Add Item</button></div>
        </form>

        @foreach ($phase->checklistItems as $item)
            <form class="row g-2 align-items-start border-top py-2" method="post" action="{{ route('phases.checklist.update', [$project, $phase, $item]) }}">
                @csrf
                @method('PATCH')
                <div class="col-lg-4"><input class="form-control" name="item_label" value="{{ $item->item_label }}" required></div>
                <div class="col-lg-2">
                    <select class="form-select" name="status">
                        @foreach (\App\Models\PhaseChecklistItem::STATUSES as $status)
                            <option value="{{ $status }}" @selected($item->status === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 form-check ps-4 pt-2"><input class="form-check-input me-2" type="checkbox" name="is_required" value="1" @checked($item->is_required)>Required</div>
                <div class="col-lg-3"><input class="form-control" name="evidence_note" value="{{ $item->evidence_note }}" placeholder="Evidence"></div>
                <div class="col-lg-1"><button class="btn btn-outline-primary w-100" type="submit">Save</button></div>
            </form>
        @endforeach
    </div>
</div>
@endsection
