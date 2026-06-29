@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Laporan Penjualan</h4>
        <p class="text-muted small mb-0">Kelola dan arsipkan laporan penjualan koperasi</p>
    </div>
    <a href="{{ route('reports.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Buat Laporan
    </a>
</div>

<!-- ── Laporan Tersimpan ─────────────────────────────── -->
<div class="card mb-5">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-bold"><i class="bi bi-archive me-2 text-success"></i>Laporan Tersimpan</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Judul Laporan</th>
                        <th>Periode</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal Dibuat</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($savedReports as $i => $report)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $report->judul }}</td>
                        <td class="small">
                            {{ $report->dari_tanggal->isoFormat('D MMM YYYY') }}
                            <span class="text-muted">—</span>
                            {{ $report->sampai_tanggal->isoFormat('D MMM YYYY') }}
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                {{ $report->creator->name }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $report->created_at->isoFormat('D MMM YYYY') }}</td>
                        <td>
                            <a href="{{ route('reports.show', $report) }}"
                               class="btn btn-sm btn-outline-info btn-action" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('reports.print', $report) }}" target="_blank"
                               class="btn btn-sm btn-outline-success btn-action" title="Cetak">
                                <i class="bi bi-printer"></i>
                            </a>
                            <a href="{{ route('reports.edit', $report) }}"
                               class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('reports.destroy', $report) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-action" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-archive fs-3 d-block mb-2 opacity-25"></i>
                            Belum ada laporan tersimpan.
                            <a href="{{ route('reports.create') }}" class="d-block mt-2 small">
                                Buat laporan pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ── Live Filter ───────────────────────────────────── -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-funnel me-2 text-primary"></i>Filter Cepat Transaksi</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}">
            </div>
            <div class="col-md-4 d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
                <a href="{{ route('reports.print_live', request()->query()) }}"
                   target="_blank" class="btn btn-outline-success">
                    <i class="bi bi-printer me-1"></i> Cetak
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Live -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="h3 fw-bold mb-0">{{ number_format($totalTransaksi) }}</div>
                    <div class="text-muted small">Total Transaksi</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success text-white">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <div class="h3 fw-bold mb-0 text-success">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                    <div class="text-muted small">Total Pendapatan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi Live -->
<div class="card mb-5">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-table me-2"></i>Hasil Filter Transaksi
        </h6>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th width="80">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $i => $sale)
                    <tr>
                        <td class="text-muted">
                            {{ $i + 1 }}
                        </td>
                        <td>
                            <span class="fw-semibold text-primary">
                                #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td>
                            {{ $sale->tanggal->isoFormat('D MMM YYYY') }}
                        </td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($sale->total_harga, 0, ',', '.') }}
                        </td>
                        <td>
                            <a href="{{ route('sales.show', $sale) }}"
                               class="btn btn-sm btn-outline-info btn-action"
                               title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-25"></i>
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                @if($sales->count() > 0)
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="text-start fw-bold">
                            TOTAL
                        </td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection