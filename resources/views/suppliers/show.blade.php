@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}" class="text-decoration-none">Supplier</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">

        {{-- Info Supplier --}}
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-truck me-2 text-primary"></i>Detail Supplier
                </h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="150" class="text-muted">Nama Supplier</th>
                                <td class="fw-semibold">{{ $supplier->nama_supplier }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Nama Kontak</th>
                                <td>{{ $supplier->nama_kontak ?: '—' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">No. HP</th>
                                <td>{{ $supplier->no_hp }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Email</th>
                                <td>{{ $supplier->email ?: '—' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Alamat</th>
                                <td>{{ $supplier->alamat ?: '—' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="140" class="text-muted">Jenis</th>
                                <td>
                                    @if($supplier->jenis === 'konsinyasi')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            <i class="bi bi-arrow-left-right me-1"></i>Konsinyasi
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                            <i class="bi bi-shop me-1"></i>Reguler
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @if($supplier->jenis === 'konsinyasi')
                            <tr>
                                <th class="text-muted">Komisi</th>
                                <td class="fw-semibold text-warning">{{ $supplier->komisi_persen }}%</td>
                            </tr>
                            @endif
                            <tr>
                                <th class="text-muted">Total Produk</th>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $totalProduk }} produk
                                    </span>
                                    @if($totalKonsinyasi > 0)
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1">
                                        {{ $totalKonsinyasi }} konsinyasi
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted">Keterangan</th>
                                <td class="text-muted">{{ $supplier->keterangan ?: '—' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Produk dari Supplier --}}
        @if($supplier->products->count() > 0)
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2"></i>Produk dari Supplier Ini</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supplier->products->sortBy('nama_produk') as $product)
                        <tr>
                            <td class="fw-semibold">{{ $product->nama_produk }}</td>
                            <td class="text-muted">{{ $product->category->nama_kategori ?? '—' }}</td>
                            <td class="text-success fw-semibold">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                <span class="{{ $product->stok <= 5 ? 'text-danger fw-bold' : '' }}">
                                    {{ $product->stok }}
                                </span>
                            </td>
                            <td>
                                @if($product->is_konsinyasi)
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Konsinyasi</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Beli Putus</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary btn-action">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-box-seam fs-2 d-block mb-2 opacity-25"></i>
                Belum ada produk yang terdaftar dari supplier ini.
                <div class="mt-2">
                    <a href="{{ route('products.create') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                    </a>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
