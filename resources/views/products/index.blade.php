@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('breadcrumb')
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Inventory Produk</h4>
        <p class="text-muted small mb-0">
            Kelola produk yang dijual di koperasi
        </p>
    </div>

    <a href="{{ route('products.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Produk
    </a>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-primary-subtle p-3">
                    <i class="bi bi-box-seam fs-4 text-primary"></i>
                </div>

                <div>
                    <div class="text-muted small">Total Produk</div>
                    <div class="fw-bold fs-5">
                        {{ $totalProduk }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-success-subtle p-3">
                    <i class="bi bi-boxes fs-4 text-success"></i>
                </div>

                <div>
                    <div class="text-muted small">Total Stok</div>
                    <div class="fw-bold fs-5">
                        {{ number_format($totalStok) }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-danger-subtle p-3">
                    <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                </div>

                <div>
                    <div class="text-muted small">Stok Menipis</div>
                    <div class="fw-bold fs-5">
                        {{ $stokMenipis }}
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
                        <th width="50">No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $product)
                    <tr>
                        <td class="text-muted">{{ $products->firstItem() + $i }}</td>
                        <td>
                            <div class="fw-semibold">{{ $product->nama_produk }}</div>
                            @if($product->deskripsi)
                            <small class="text-muted">{{ Str::limit($product->deskripsi, 40) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                {{ $product->category->nama_kategori }}
                            </span>
                        </td>
                        <td>
                            @if($product->supplier)
                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                    {{ $product->supplier->nama_supplier }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stok <= 5)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $product->stok }}
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $product->stok }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-info btn-action" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-action" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-box-seam fs-3 d-block mb-2 opacity-25"></i>
                            Belum ada produk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection