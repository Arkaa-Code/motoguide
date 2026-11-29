<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - MotoGuide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/motoguide.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div style="max-width: 420px; width: 100%;">
            <div class="text-center mb-4">
                <span class="mg-brand text-mg" style="color: var(--mg-dark);">
                    <i class="bi bi-wrench-adjustable-circle-fill" style="color: var(--mg-primary);"></i> MotoGuide
                </span>
            </div>
            <div class="card p-4">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>