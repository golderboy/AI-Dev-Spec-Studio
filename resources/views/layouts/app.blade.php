<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'AI Dev Spec Studio' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f7f9fc; }
        .navbar { border-bottom: 1px solid #dde5ef; }
        .card { border-radius: 8px; border-color: #dfe7f1; }
        .btn, .form-control, .form-select { min-height: 44px; }
        .code, code, pre { font-family: Consolas, Monaco, monospace; }
        pre { white-space: pre-wrap; background: #0f172a; color: #e2e8f0; border-radius: 8px; padding: 1rem; }
        .status-badge { border: 1px solid rgba(0,0,0,.1); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('projects.index') }}">AI Dev Spec Studio</a>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('project-presets.index') }}">Healthcare Presets</a>
            <a class="btn btn-primary" href="{{ route('projects.create') }}">สร้างโปรเจกต์</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold">ตรวจสอบข้อมูลอีกครั้ง</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
