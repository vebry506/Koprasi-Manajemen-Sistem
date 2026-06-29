@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('breadcrumb')
    <li class="breadcrumb-item active">Kategori</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Manajemen Kategori</h4>
        <p class="text-muted small mb-0">
            Kelola kategori produk koperasi
        </p>
    </div>

    <a href="{{ route('categories.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Kategori
    </a>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">

            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-primary-subtle p-3">
                    <i class="bi bi-tags fs-4 text-primary"></i>
                </div>

                <div>
                    <div class="text-muted small">
                        Total Kategori
                    </div>

                    <div class="fw-bold fs-5">
                        {{ $totalKategori }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">

            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-success-subtle p-3">
                    <i class="bi bi-box-seam fs-4 text-success"></i>
                </div>

                <div>
                    <div class="text-muted small">
                        Total Produk
                    </div>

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

                <div class="rounded-circle bg-warning-subtle p-3">
                    <i class="bi bi-check2-circle fs-4 text-warning"></i>
                </div>

                <div>
                    <div class="text-muted small">
                        Kategori Digunakan
                    </div>

                    <div class="fw-bold fs-5">
                        {{ $kategoriTerpakai }}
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
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $i => $cat)
                    <tr>
                        <td class="text-muted">{{ $categories->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $cat->nama_kategori }}</td>
                        <td class="text-muted">{{ $cat->deskripsi ?: '—' }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                {{ $cat->products_count }} produk
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('categories.show', $cat) }}" class="btn btn-sm btn-outline-info btn-action" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('categories.edit', $cat) }}" class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini?')">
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
                            <i class="bi bi-tags fs-3 d-block mb-2 opacity-25"></i>
                            Belum ada kategori.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
    <div class="card-footer bg-transparent">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection