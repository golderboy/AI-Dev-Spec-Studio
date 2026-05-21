<form method="post" action="{{ $action }}" class="card card-body">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <label class="form-label" for="phase_name">Phase name</label>
            <input class="form-control" id="phase_name" name="phase_name" value="{{ old('phase_name', $phase?->phase_name) }}" required>
        </div>
        <div class="col-lg-2">
            <label class="form-label" for="phase_order">Order</label>
            <input class="form-control" id="phase_order" name="phase_order" type="number" value="{{ old('phase_order', $phase?->phase_order ?? 1) }}" required>
        </div>
        <div class="col-lg-2">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $phase?->status ?? 'Not Started') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="2">{{ old('description', $phase?->description) }}</textarea>
        </div>
        <div class="col-lg-6">
            <label class="form-label" for="scope">Scope</label>
            <textarea class="form-control" id="scope" name="scope" rows="5">{{ old('scope', $phase?->scope) }}</textarea>
        </div>
        <div class="col-lg-6">
            <label class="form-label" for="out_of_scope">Out of scope</label>
            <textarea class="form-control" id="out_of_scope" name="out_of_scope" rows="5">{{ old('out_of_scope', $phase?->out_of_scope) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="definition_of_done">Definition of Done</label>
            <textarea class="form-control" id="definition_of_done" name="definition_of_done" rows="4">{{ old('definition_of_done', $phase?->definition_of_done) }}</textarea>
        </div>
    </div>
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save Phase</button>
        <a class="btn btn-outline-secondary" href="{{ route('phases.index', $project) }}">Cancel</a>
    </div>
</form>
