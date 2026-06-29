<nav id="sidebar">
    <div class="sidebar-brand">

        <img src="{{ asset('images/logo.png') }}" 
            alt="Logo Sekolah" 
            class="logo-sekolah">

        <div>
            <h6>Koperasi Siswa</h6>
            <h5>SMK Negeri 1 Kuningan</h5>
        </div>

    </div>

    <div class="nav-section-label">Menu Utama</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Transaksi</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('sales.index') }}"
               class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Penjualan
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Manajemen Data</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('products.index') }}"
               class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Produk
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('suppliers.index') }}"
               class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Supplier / Konsinyasi
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Laporan</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Laporan Penjualan
            </a>
        </li>
    </ul>
</nav>
