@extends('layouts.app', ['title' => 'โปรเจกต์ทั้งหมด'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">โปรเจกต์ทั้งหมด</h1>
        <div class="text-secondary">จัดการ requirement และเอกสารส่งต่อ AI Dev</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>โปรเจกต์</th>
                <th>ประเภท</th>
                <th>สถานะ</th>
                <th>เอกสาร</th>
                <th class="text-end">คำสั่ง</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($projects as $project)
                <tr>
                    <td>
                        <a class="fw-semibold" href="{{ route('projects.show', $project) }}">{{ $project->name }}</a>
                        <div><code>{{ $project->slug }}</code></div>
                    </td>
                    <td>{{ $project->type }}</td>
                    <td><span class="badge text-bg-light status-badge">{{ $project->status }}</span></td>
                    <td>{{ $project->documents_count }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('projects.show', $project) }}">เปิด</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center text-secondary py-5" colspan="5">ยังไม่มีโปรเจกต์ เริ่มจากปุ่มสร้างโปรเจกต์ด้านบน</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $projects->links() }}</div>
@endsection
