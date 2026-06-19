<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &mdash; {{ config('app.name') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-w: 250px; }
        body { background:#f4f6f9; }
        .sidebar {
            width: var(--sidebar-w); position: fixed; top:0; left:0; bottom:0;
            background:#1e293b; color:#cbd5e1; overflow-y:auto; z-index:1030;
            transition: transform .25s ease;
        }
        .sidebar .brand { color:#fff; font-weight:700; padding:1rem 1.25rem; font-size:1.05rem; border-bottom:1px solid #334155; }
        .sidebar .nav-link { color:#cbd5e1; padding:.6rem 1.25rem; border-radius:0; }
        .sidebar .nav-link:hover { background:#334155; color:#fff; }
        .sidebar .nav-link.active { background:#0d6efd; color:#fff; }
        .sidebar .nav-link i { width:22px; }
        .sidebar .nav-heading { font-size:.7rem; text-transform:uppercase; letter-spacing:.05em; color:#64748b; padding:1rem 1.25rem .25rem; }
        .content { margin-left: var(--sidebar-w); }
        .topbar { background:#fff; border-bottom:1px solid #e2e8f0; }
        .kpi-card .kpi-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
        @media (max-width: 991.98px){
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .content { margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.sidebar')

    <div class="content">
        @include('partials.navbar')

        <main class="p-3 p-md-4">
            @include('partials.breadcrumbs')
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.querySelector('.sidebar')?.classList.toggle('show');
        });
        // CSRF for any fetch usage
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    </script>
    @stack('scripts')
</body>
</html>
