<div id="topbar" class="d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary" id="sidebar-toggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <nav aria-label="breadcrumb" class="d-none d-md-block">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a>
                </li>
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-success-subtle text-success border border-success-subtle d-none d-sm-inline">
            <i class="bi bi-circle-fill me-1" style="font-size:0.45rem"></i> Online
        </span>
        <span class="d-none d-lg-inline text-muted small">
            {{ now()->isoFormat('dddd, D MMMM YYYY') }}
        </span>

        <!-- User Dropdown -->
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2"
                    type="button" data-bs-toggle="dropdown">
                <div style="width:28px;height:28px;background:#2d6a4f;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;color:white;font-size:0.75rem;font-weight:700;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="d-none d-md-inline small fw-semibold">{{ Auth::user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width:200px">
                <li>
                    <div class="px-3 py-2 border-bottom">
                        <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size:0.75rem">{{ Auth::user()->email }}</div>
                    </div>
                </li>
                <li>
                    <a class="dropdown-item small py-2" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item small py-2 text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>