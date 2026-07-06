<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - RestoOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #2d3748; }
        .sidebar .nav-link { color: #a0aec0; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #e53e3e; color: white; }
        .sidebar .nav-link i { width: 20px; }
        .main-content { background: #f7fafc; min-height: 100vh; }
        .topbar { background: white; border-bottom: 1px solid #e2e8f0; }
        .stat-card { border: none; border-radius: 12px; }
    </style>
</head>
<body>
<div class="d-flex">

    {{-- Sidebar --}}
    <div class="sidebar p-3" style="width: 250px; min-width: 250px;">
        <div class="text-white text-center py-3 mb-4">
            <h5 class="mb-0"><i class="bi bi-shop"></i> RestoOrder</h5>
            <small class="text-muted">Admin Panel</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
               href="{{ route('admin.orders.index') }}">
                <i class="bi bi-receipt"></i> Pesanan
            </a>
            <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}"
               href="{{ route('admin.menus.index') }}">
                <i class="bi bi-journal-text"></i> Menu
            </a>
            <a class="nav-link {{ request()->routeIs('admin.mejas.*') ? 'active' : '' }}"
               href="{{ route('admin.mejas.index') }}">
                <i class="bi bi-grid-3x3-gap"></i> Kelola Meja
            </a>
            <hr class="border-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    {{-- Main Content --}}
    <div class="main-content flex-grow-1">
        <div class="topbar px-4 py-3 d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h6>
            <span class="text-muted">{{ Auth::user()->name }}</span>
        </div>
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>