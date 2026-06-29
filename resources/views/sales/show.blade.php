@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('sales.index') }}" class="text-decoration-none">Penjualan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Header Card -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-1">
                            Transaksi #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
                        </h5>
                        <p class="text-muted mb-0">{{ $sale->tanggal->isoFormat('dddd, D MMMM YYYY') }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('sales.edit', $sale) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <hr>

                <div class="row g-3">
                    <div class="col-md-12 text-md-end">
                        <div class="small text-muted mb-1">Total Pembayaran</div>
                        <div class="fs-3 fw-bold text-success">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Detail Produk</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->saleDetails as $detail)
                        <tr>
                            <td class="fw-semibold">{{ $detail->product->nama_produk }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ $detail->product->category->nama_kategori }}</span></td>
                            <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $detail->jumlah }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-success">
                        <tr>
                            <td colspan="4" class="fw-bold text-end">TOTAL</td>
                            <td class="fw-bold text-end fs-5">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <a href="{{ route('sales.edit', $sale) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit Transaksi
                </a>
                <form action="{{ route('sales.destroy', $sale) }}" method="POST"
                      onsubmit="return confirm('Hapus transaksi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection