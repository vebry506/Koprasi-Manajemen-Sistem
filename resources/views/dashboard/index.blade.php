@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <p class="text-muted small mb-0">Ringkasan aktivitas koperasi hari ini</p>
    </div>
    <a href="{{ route('sales.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
    </a>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-0">{{ number_format($totalProduk) }}</div>
                <div class="text-muted small mt-1">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-0">{{ number_format($totalKategori) }}</div>
                <div class="text-muted small mt-1">Total Kategori</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-0">{{ number_format($totalSupplier) }}</div>
                <div class="text-muted small mt-1">Total Supplier</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-0">{{ number_format($totalTransaksi) }}</div>
                <div class="text-muted small mt-1">Total Transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-8 col-lg-2-4">
        <div class="card stat-card h-100 border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon bg-success text-white">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <div class="h4 fw-bold mb-0 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                <div class="text-muted small mt-1">Total Pendapatan</div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (min-width: 992px) {
        .col-lg-2-4 { flex: 0 0 20%; max-width: 20%; }
    }
</style>

<!-- Recent Sales -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-success"></i>Transaksi Terbaru</h6>
        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                    <tr>
                        <td><span class="fw-semibold">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                        <td>{{ $sale->tanggal->isoFormat('D MMM YYYY') }}</td>
                        <td class="fw-semibold text-success">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection