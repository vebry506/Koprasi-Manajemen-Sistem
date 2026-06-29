@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('reports.index') }}" class="text-decoration-none">Laporan</a>
    </li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1">{{ $report->judul }}</h4>
        <p class="text-muted small mb-0">
            Periode:
            {{ $report->dari_tanggal->isoFormat('D MMMM YYYY') }}
            —
            {{ $report->sampai_tanggal->isoFormat('D MMMM YYYY') }}
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('reports.print', $report) }}" target="_blank" class="btn btn-success">
            <i class="bi bi-printer me-1"></i> Cetak
        </a>

        <a href="{{ route('reports.edit', $report) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>

        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<!-- Info -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <div class="h3 fw-bold mb-0">
                        {{ $report->total_transaksi }}
                    </div>
                    <div class="text-muted small">
                        Total Transaksi
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success text-white">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <div class="fw-bold text-success" style="font-size:1.1rem">
                        Rp {{ number_format($report->total_pendapatan,0,',','.') }}
                    </div>

                    <div class="text-muted small">
                        Total Pendapatan
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="small text-muted mb-1">
                    Dibuat Oleh
                </div>

                <div class="fw-semibold">
                    {{ $report->creator->name }}
                </div>

                <div class="small text-muted">
                    {{ $report->created_at->isoFormat('D MMM YYYY, HH:mm') }}
                </div>
            </div>
        </div>
    </div>

</div>

@if($report->keterangan)
<div class="card mb-4">
    <div class="card-body">
        <h6 class="fw-bold mb-2">
            <i class="bi bi-chat-left-text me-2 text-info"></i>
            Keterangan
        </h6>

        <p class="mb-0 text-muted">
            {{ $report->keterangan }}
        </p>
    </div>
</div>
@endif


<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-table me-2"></i>
            Data Transaksi
        </h6>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th width="60"></th>
                    </tr>
                </thead>

                <tbody>

                @forelse($report->sales as $sale)

                    <tr>

                        <td>
                            <span class="fw-semibold text-primary">
                                #{{ str_pad($sale->id,5,'0',STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>
                            {{ $sale->tanggal->isoFormat('D MMM YYYY') }}
                        </td>

                        <td class="text-end fw-semibold text-success">
                            Rp {{ number_format($sale->total_harga,0,',','.') }}
                        </td>

                        <td>
                            <a href="{{ route('sales.show',$sale) }}"
                               class="btn btn-sm btn-outline-primary btn-action">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>

                @endforelse

                </tbody>

                @if($report->sales->count())

                <tfoot class="table-light">

                    <tr>
                        <td colspan="2" class="fw-bold text-end">
                            TOTAL
                        </td>

                        <td class="fw-bold text-end text-success">
                            Rp {{ number_format($report->total_pendapatan,0,',','.') }}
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