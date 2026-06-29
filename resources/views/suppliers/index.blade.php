@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('breadcrumb')
    <li class="breadcrumb-item active">Supplier</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">Manajemen Supplier / Konsinyasi</h4>
        <p class="text-muted small mb-0">Kelola data supplier dan mitra konsinyasi koperasi</p>
    </div>
    <a href="{{ route('suppliers.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Tambah Supplier
    </a>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary-subtle p-3">
                    <i class="bi bi-truck fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Supplier</div>
                    <div class="fw-bold fs-5">{{ $suppliers->total() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning-subtle p-3">
                    <i class="bi bi-arrow-left-right fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Konsinyasi</div>
                    <div class="fw-bold fs-5">{{ \App\Models\Supplier::where('jenis','konsinyasi')->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info-subtle p-3">
                    <i class="bi bi-shop fs-4 text-info"></i>
                </div>
                <div>
                    <div class="text-muted small">Reguler</div>
                    <div class="fw-bold fs-5">{{ \App\Models\Supplier::where('jenis','reguler')->count() }}</div>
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
                        <th>Nama Supplier</th>
                        <th>Kontak / HP</th>
                        <th>Jenis</th>
                        <th>Komisi</th>
                        <th>Jml Produk</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $i => $supplier)
                    <tr>
                        <td class="text-muted">{{ $suppliers->firstItem() + $i }}</td>
                        <td>
                            <div class="fw-semibold">{{ $supplier->nama_supplier }}</div>
                            @if($supplier->nama_kontak)
                            <div class="text-muted small"><i class="bi bi-person me-1"></i>{{ $supplier->nama_kontak }}</div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $supplier->no_hp }}</div>
                            @if($supplier->email)
                            <div class="text-muted small">{{ $supplier->email }}</div>
                            @endif
                        </td>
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
                        <td>
                            @if($supplier->jenis === 'konsinyasi')
                                <span class="fw-semibold text-warning">{{ $supplier->komisi_persen }}%</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                {{ $supplier->products_count }} produk
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-sm btn-outline-info btn-action" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-action" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-truck fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada data supplier.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($suppliers->hasPages())
    <div class="card-footer bg-transparent">
        {{ $suppliers->links() }}
    </div>
    @endif
</div>
@endsection
