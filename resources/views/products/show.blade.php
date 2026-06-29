@extends('layouts.app')

@section('title', 'Detail Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Produk</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Detail Produk</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="160" class="text-muted">Nama Produk</th>
                        <td class="fw-semibold">{{ $product->nama_produk }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Kategori</th>
                        <td><span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ $product->category->nama_kategori }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Supplier</th>
                        <td>
                            @if($product->supplier)
                                <span class="badge bg-info-subtle text-info border border-info-subtle">{{ $product->supplier->nama_supplier }}</span>
                                <small class="text-muted ms-1">({{ ucfirst($product->supplier->jenis) }})</small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Harga</th>
                        <td class="fw-bold text-success fs-5">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Stok</th>
                        <td>
                            @if($product->stok <= 5)
                                <span class="badge bg-danger">{{ $product->stok }} unit</span>
                                <small class="text-danger ms-1"><i class="bi bi-exclamation-triangle-fill"></i> Stok menipis</small>
                            @else
                                <span class="badge bg-success">{{ $product->stok }} unit</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Deskripsi</th>
                        <td>{{ $product->deskripsi ?: '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Ditambahkan</th>
                        <td>{{ $product->created_at->isoFormat('D MMMM YYYY') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection