@extends('layouts.app', ['title' => 'Project Intake'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Project Intake</h1>
        <div class="text-secondary">{{ $project->name }} / <code>{{ $project->slug }}</code></div>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">กลับ</a>
</div>

<form class="card card-body" method="post" action="{{ route('intake.update', $project) }}">
    @csrf
    @method('PUT')

    <h2 class="h5 mb-3">1. เป้าหมายและผู้ใช้</h2>
    <div class="row g-3 mb-4">
        <div class="col-12">
            <label class="form-label" for="problem_statement">ปัญหาที่ต้องการแก้</label>
            <textarea class="form-control" id="problem_statement" name="problem_statement" rows="3" required>{{ old('problem_statement', $intake->problem_statement) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="project_goal">เป้าหมายโปรเจกต์</label>
            <textarea class="form-control" id="project_goal" name="project_goal" rows="3" required>{{ old('project_goal', $intake->project_goal) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="primary_users">ผู้ใช้หลัก</label>
            <textarea class="form-control" id="primary_users" name="primary_users" rows="3" required>{{ old('primary_users', $intake->primary_users) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="secondary_users">ผู้ใช้รอง</label>
            <textarea class="form-control" id="secondary_users" name="secondary_users" rows="3">{{ old('secondary_users', $intake->secondary_users) }}</textarea>
        </div>
    </div>

    <h2 class="h5 mb-3">2. ข้อมูลและขอบเขต</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <label class="form-label" for="data_source">Data Source</label>
            <textarea class="form-control" id="data_source" name="data_source" rows="3" required>{{ old('data_source', $intake->data_source) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="read_write_mode">Read/Write Mode</label>
            <select class="form-select" id="read_write_mode" name="read_write_mode" required>
                @foreach ($readWriteModes as $mode)
                    <option value="{{ $mode }}" @selected(old('read_write_mode', $intake->read_write_mode) === $mode)>{{ $mode }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="known_tables">Known Tables</label>
            <textarea class="form-control code" id="known_tables" name="known_tables" rows="4">{{ old('known_tables', $intake->known_tables) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="known_fields">Known Fields</label>
            <textarea class="form-control code" id="known_fields" name="known_fields" rows="4">{{ old('known_fields', $intake->known_fields) }}</textarea>
        </div>
    </div>

    <h2 class="h5 mb-3">3. หน้าจอ รายงาน และข้อจำกัด</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label" for="screens_required">Screens Required</label>
            <textarea class="form-control" id="screens_required" name="screens_required" rows="3" required>{{ old('screens_required', $intake->screens_required) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="filters_required">Filters Required</label>
            <textarea class="form-control" id="filters_required" name="filters_required" rows="3">{{ old('filters_required', $intake->filters_required) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="reports_required">Reports Required</label>
            <textarea class="form-control" id="reports_required" name="reports_required" rows="3">{{ old('reports_required', $intake->reports_required) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="charts_required">Charts Required</label>
            <textarea class="form-control" id="charts_required" name="charts_required" rows="3">{{ old('charts_required', $intake->charts_required) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="constraints">Constraints</label>
            <textarea class="form-control" id="constraints" name="constraints" rows="4" required>{{ old('constraints', $intake->constraints) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="non_goals">Non Goals</label>
            <textarea class="form-control" id="non_goals" name="non_goals" rows="4">{{ old('non_goals', $intake->non_goals) }}</textarea>
        </div>
    </div>

    <h2 class="h5 mb-3">4. AI Target และเอกสารที่จะ export</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="form-label">Target AI Tools</div>
            @foreach ($targetAiTools as $tool)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="tool_{{ $loop->index }}" name="target_ai_tools[]" value="{{ $tool }}" @checked(in_array($tool, old('target_ai_tools', $intake->target_ai_tools ?: []), true))>
                    <label class="form-check-label" for="tool_{{ $loop->index }}">{{ $tool }}</label>
                </div>
            @endforeach
        </div>
        <div class="col-md-6">
            <div class="form-label">Export Documents</div>
            @foreach ($exportDocuments as $document)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="doc_{{ $loop->index }}" name="export_documents[]" value="{{ $document }}" @checked(in_array($document, old('export_documents', $intake->export_documents ?: []), true))>
                    <label class="form-check-label code" for="doc_{{ $loop->index }}">{{ $document }}</label>
                </div>
            @endforeach
        </div>
        <div class="col-12">
            <label class="form-label" for="notes">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="4">{{ old('notes', $intake->notes) }}</textarea>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">บันทึก Intake</button>
        <a class="btn btn-outline-secondary" href="{{ route('projects.show', $project) }}">ยกเลิก</a>
    </div>
</form>
@endsection
