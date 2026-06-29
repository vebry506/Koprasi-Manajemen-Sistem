@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item active">Penjualan</li>
@endsection

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-0">Transaksi Penjualan</h4>
            <p class="text-muted small mb-0">Kelola seluruh transaksi kasir koperasi</p>
        </div>
        <a href="{{ route('sales.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-primary-subtle p-3">
                    <i class="bi bi-receipt fs-4 text-primary"></i>
                </div>

                <div>
                    <div class="text-muted small">
                        Total Transaksi
                    </div>

                    <div class="fw-bold fs-5">
                        {{ number_format($totalTransaksi) }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-success-subtle p-3">
                    <i class="bi bi-cash-stack fs-4 text-success"></i>
                </div>

                <div>
                    <div class="text-muted small">
                        Total Penjualan
                    </div>

                    <div class="fw-bold fs-5">
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-warning-subtle p-3">
                    <i class="bi bi-calendar-check fs-4 text-warning"></i>
                </div>

                <div>
                    <div class="text-muted small">
                        Transaksi Hari Ini
                    </div>

                    <div class="fw-bold fs-5">
                        {{ $transaksiHariIni }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $i => $sale)
                        <tr>
                            <td class="text-muted">{{ $sales->firstItem() + $i }}</td>
                            <td><span class="fw-semibold text-primary">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                            <td>{{ $sale->tanggal->isoFormat('D MMM YYYY') }}</td>
                            <td class="fw-bold text-success">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-info btn-action" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('sales.edit', $sale) }}" class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger btn-action" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-receipt fs-3 d-block mb-2 opacity-25"></i>
                                Belum ada transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection