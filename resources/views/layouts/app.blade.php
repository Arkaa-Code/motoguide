<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MotoGuide') - MotoGuide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/motoguide.css') }}" rel="stylesheet">
</head>
<body>
    {{-- Top bar (hanya tampil di HP) --}}
    <header class="mg-topbar d-lg-none d-flex align-items-center justify-content-between p-3">
        <span class="mg-brand"><i class="bi bi-wrench-adjustable-circle-fill"></i> MotoGuide</span>
        <button class="btn btn-outline-light btn-sm" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
            <i class="bi bi-list fs-5"></i>
        </button>
    </header>

    {{-- Menu geser (HP) --}}
    <div class="offcanvas offcanvas-start mg-sidebar" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-body p-0">
            @include('layouts.partials.sidebar')
        </div>
    </div>

    <div class="d-flex">
        {{-- Sidebar tetap (desktop) --}}
        <aside class="mg-sidebar d-none d-lg-block">
            @include('layouts.partials.sidebar')
        </aside>

        <main class="flex-grow-1 p-3 p-md-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>