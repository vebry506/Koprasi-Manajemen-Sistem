<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir Koperasi') — SMK Negeri 1 Kuningan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1a2942;
            --sidebar-hover: #243550;
            --sidebar-active: #2d6a4f;
            --accent: #2d6a4f;
            --accent-light: #40916c;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f0f2f5;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        #sidebar .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.2);

            display: flex;
            align-items: center;
            gap: 12px;
        }

        #sidebar .logo-sekolah {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        #sidebar .sidebar-brand h6 {
            color: #b7e4c7;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin: 0;
        }

        #sidebar .sidebar-brand h5 {
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            margin: 0.2rem 0 0;
        }

        #sidebar .nav-section-label {
            color: rgba(255,255,255,0.35);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 1.2rem 1.5rem 0.4rem;
        }

        #sidebar .nav-link {
            color: rgba(255,255,255,0.72);
            padding: 0.6rem 1.5rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 0;
            transition: all 0.2s;
        }

        #sidebar .nav-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }

        #sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        #sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            font-weight: 600;
        }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        #topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .page-content {
            padding: 1.5rem;
            flex: 1;
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        /* Tables */
        .table th {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }

        .table td {
            font-size: 0.875rem;
            vertical-align: middle;
        }

        /* Buttons */
        .btn-action {
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            border: none;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #374151;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border-color: #d1d5db;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-light);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.15);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f3f4f6;
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.25rem;
        }

        /* Toggle button */
        #sidebar-toggle {
            display: none;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #main-content {
                margin-left: 0;
            }

            #sidebar-toggle {
                display: block;
            }

            .overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }

            .overlay.show {
                display: block;
            }
        }

        footer {
            background: #fff;
            border-top: 1px solid #e5e7eb;
            padding: 0.75rem 1.5rem;
            font-size: 0.8rem;
            color: #9ca3af;
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
@include('layouts.sidebar')

<!-- Main Content -->
<div id="main-content">

    <!-- Topbar -->
    @include('layouts.navbar')

    <!-- Flash Messages -->
    <div class="page-content pb-0 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="page-content">
        @yield('content')
    </div>

    @include('layouts.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggle  = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    toggle?.addEventListener('click', () => {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
</script>
@stack('scripts')
</body>
</html>