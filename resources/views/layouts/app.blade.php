<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Administrasi Notaris Marcellino Vincentcio — Manajemen akta, klien, dan kalkulasi PPh Final secara terpadu.">
    <title>@yield('title', 'Dashboard') — Notaris Marcellino Vincentcio</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Custom Brand CSS -->
    <link rel="stylesheet" href="/css/custom.css?v={{ time() }}">
    @stack('styles')
</head>
<body>

<!-- ═══ SIDEBAR ═════════════════════════════════════════ -->
<nav id="sidebar" aria-label="Navigasi Utama">

    <!-- Brand Logo -->
    <a class="sidebar-brand" href="{{ route('dashboard') }}">
        <div class="brand-icon">N</div>
        <div class="brand-text">
            Notaris Marcellino Vincentcio
            <small>Sistem Administrasi</small>
        </div>
    </a>

    <!-- Navigation -->
    <div class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           id="nav-dashboard">
            <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
            Dashboard
        </a>

        <a href="{{ route('clients.index') }}"
           class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"
           id="nav-clients">
            <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
            Data Master Klien
        </a>

        <a href="{{ route('calculator.index') }}"
           class="nav-link {{ request()->routeIs('calculator.*') ? 'active' : '' }}"
           id="nav-calculator">
            <span class="nav-icon"><i class="bi bi-cpu-fill"></i></span>
            Kalkulator Pajak
            <span class="badge badge-gold ms-auto" style="font-size:0.6rem;">AI</span>
        </a>

        <a href="{{ route('trackings.index') }}"
           class="nav-link {{ request()->routeIs('trackings.*') ? 'active' : '' }}"
           id="nav-trackings">
            <span class="nav-icon"><i class="bi bi-diagram-3-fill"></i></span>
            Tracking Dokumen
        </a>

        <a href="{{ route('gis.index') }}"
           class="nav-link {{ request()->routeIs('gis.*') ? 'active' : '' }}"
           id="nav-gis">
            <span class="nav-icon"><i class="bi bi-map-fill"></i></span>
            Peta GIS
        </a>

        <a href="{{ route('documents.index') }}"
           class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}"
           id="nav-documents">
            <span class="nav-icon"><i class="bi bi-file-earmark-text-fill"></i></span>
            Kuitansi &amp; Dokumen
        </a>

    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle"></i>
            <span>{{ Auth::user()->name ?? 'Administrator' }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm w-100 text-start p-0"
                    id="btn-logout"
                    style="background:transparent;color:rgba(255,255,255,0.5);border:none;font-size:0.78rem;">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar dari Sistem
            </button>
        </form>
    </div>
</nav>

<!-- Sidebar Backdrop for Mobile -->
<div id="sidebar-backdrop" class="d-md-none"></div>

<!-- ═══ MAIN CONTENT ═════════════════════════════════════ -->
<div id="main-content">

    <!-- Top Navbar -->
    <header class="top-navbar">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-link text-primary d-md-none p-0 me-2" id="btn-toggle-sidebar" style="text-decoration:none;">
                <i class="bi bi-list" style="font-size:1.75rem;"></i>
            </button>
            <div class="brand-icon-mobile d-md-none me-2">N</div>
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
        </div>
        <div class="navbar-user">
            <span class="d-none d-sm-inline" style="font-size:0.82rem;color:var(--color-text-muted);">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="page-body animate-fade">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-left-success mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnToggle = document.getElementById('btn-toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        
        if(btnToggle && sidebar) {
            btnToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('open');
                if(backdrop) backdrop.classList.toggle('show');
            });
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && sidebar.classList.contains('open') && !sidebar.contains(e.target)) {
                    sidebar.classList.remove('open');
                    if(backdrop) backdrop.classList.remove('show');
                }
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
