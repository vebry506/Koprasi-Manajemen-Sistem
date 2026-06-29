@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}" class="text-decoration-none">Kategori</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold"><i class="bi bi-tags me-2 text-primary"></i>Detail Kategori</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="180" class="text-muted">Nama Kategori</th>
                        <td class="fw-semibold">{{ $category->nama_kategori }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Deskripsi</th>
                        <td>{{ $category->deskripsi ?: '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Dibuat</th>
                        <td>{{ $category->created_at->isoFormat('D MMMM YYYY, HH:mm') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($category->products->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Produk dalam Kategori Ini</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->products as $product)
                        <tr>
                            <td>{{ $product->nama_produk }}</td>
                            <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td>{{ $product->stok }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection