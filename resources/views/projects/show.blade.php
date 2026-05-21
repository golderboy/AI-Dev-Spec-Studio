@extends('layouts.app', ['title' => $project->name])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $project->name }}</h1>
        <div><code>{{ $project->slug }}</code> <span class="badge text-bg-light status-badge">{{ $project->status }}</span></div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('projects.edit', $project) }}">แก้ไข</a>
        <form method="post" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('ยืนยันการลบโปรเจกต์นี้?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger" type="submit">ลบ</button>
        </form>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-body h-100">
            <h2 class="h5">Project Intake</h2>
            <p class="text-secondary mb-3">{{ $project->intake ? 'กรอกข้อมูลแล้ว สามารถ generate เอกสารได้' : 'ยังต้องกรอกข้อมูล intake ก่อน generate เอกสาร' }}</p>
            <a class="btn btn-primary" href="{{ route('intake.edit', $project) }}">{{ $project->intake ? 'แก้ไข Intake' : 'กรอก Intake' }}</a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-body h-100">
            <h2 class="h5">Document Generator</h2>
            <p class="text-secondary mb-3">สร้างไฟล์ markdown จากข้อมูล manual intake</p>
            <form method="post" action="{{ route('documents.generate', $project) }}">
                @csrf
                <button class="btn btn-success w-100" type="submit" @disabled(! $project->intake)>Generate Markdown</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-body h-100">
            <h2 class="h5">Export</h2>
            <p class="text-secondary mb-3">ดาวน์โหลด ZIP รวมเอกสารล่าสุด</p>
            <div class="d-grid gap-2">
                <a class="btn btn-outline-primary" href="{{ route('documents.index', $project) }}">เปิด Document Builder</a>
                <a class="btn btn-outline-primary" href="{{ route('prompts.index', $project) }}">เปิด Prompt Factory</a>
                <a class="btn btn-outline-primary" href="{{ route('ai.workspace', $project) }}">เปิด AI Workspace</a>
                <a class="btn btn-outline-primary" href="{{ route('presets.index', $project) }}">Healthcare Presets</a>
                <a class="btn btn-outline-secondary" href="{{ route('quality.show', $project) }}">Quality Gate</a>
                <a class="btn btn-outline-primary" href="{{ route('workflow.show', $project) }}">Workflow Board</a>
                <a class="btn btn-outline-primary" href="{{ route('reviews.index', $project) }}">Review Notes</a>
                <a class="btn btn-outline-primary" href="{{ route('export-readiness.show', $project) }}">Export Readiness</a>
                <a class="btn btn-outline-primary" href="{{ route('documents.zip', $project) }}">Download ZIP</a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white fw-semibold">เอกสารล่าสุด</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>ไฟล์</th>
                <th>สร้างล่าสุด</th>
                <th class="text-end">คำสั่ง</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($project->documents as $document)
                <tr>
                    <td><code>{{ $document->filename }}</code><div class="text-secondary">{{ $document->title }}</div></td>
                    <td>{{ $document->generated_at?->format('Y-m-d H:i') }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('documents.show', [$project, $document]) }}" aria-label="Preview {{ $document->filename }}">Preview</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('documents.download', [$project, $document]) }}" aria-label="Download {{ $document->filename }}">Download</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center text-secondary py-5" colspan="3">ยังไม่มีเอกสาร กรอก intake แล้วกด Generate Markdown</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
