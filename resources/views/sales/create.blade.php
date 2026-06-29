@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('sales.index') }}" class="text-decoration-none">Penjualan</a></li>
    <li class="breadcrumb-item active">Transaksi Baru</li>
@endsection

@section('content')
<div class="row g-4">
    <!-- Form -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-cart-plus me-2 text-success"></i>Transaksi Penjualan Baru</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                                   value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Items Section -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label mb-0 fw-semibold">Daftar Produk</label>
                            <button type="button" class="btn btn-sm btn-outline-success" id="addItem">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                            </button>
                        </div>

                        <div id="itemsContainer">
                            <!-- Item row template will be added by JS -->
                        </div>

                        @error('items') <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                    </div>

                    <!-- Total -->
                    <div class="border-top pt-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold fs-5">TOTAL</span>
                            <span class="fw-bold fs-4 text-success" id="grandTotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-5">
                            <i class="bi bi-check-circle me-1"></i> Simpan Transaksi
                        </button>
                        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Product Reference -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Referensi Produk</h6>
            </div>
            <div class="card-body p-0" style="max-height:480px;overflow-y:auto">
                <table class="table table-sm mb-0">
                    <thead class="sticky-top">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="{{ $product->stok == 0 ? 'text-muted' : '' }}">
                            <td class="small">{{ $product->nama_produk }}</td>
                            <td class="small">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="small">
                                @if($product->stok <= 5)
                                    <span class="text-danger fw-bold">{{ $product->stok }}</span>
                                @else
                                    {{ $product->stok }}
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const products = @json($products->keyBy('id'));
let itemIndex = 0;

function formatRp(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

function buildProductOptions() {
    let opts = '<option value="">— Pilih Produk —</option>';
    Object.values(products).forEach(p => {
        opts += `<option value="${p.id}" data-harga="${p.harga}" data-stok="${p.stok}">${p.nama_produk} (Stok: ${p.stok})</option>`;
    });
    return opts;
}

function addItemRow(data = {}) {
    const idx = itemIndex++;
    const row = document.createElement('div');
    row.className = 'row g-2 align-items-end mb-2 item-row';
    row.dataset.idx = idx;
    row.innerHTML = `
        <div class="col-md-5">
            <label class="form-label small">Produk</label>
            <select name="items[${idx}][product_id]" class="form-select form-select-sm product-select" required>
                ${buildProductOptions()}
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Jumlah</label>
            <input type="number" name="items[${idx}][jumlah]" class="form-control form-control-sm qty-input"
                   min="1" value="${data.jumlah || 1}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Subtotal</label>
            <input type="text" class="form-control form-control-sm subtotal-display bg-light" readonly value="Rp 0">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="button" class="btn btn-sm btn-outline-danger w-100 remove-item">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;

    if (data.product_id) {
        row.querySelector('.product-select').value = data.product_id;
    }

    row.querySelector('.product-select').addEventListener('change', () => recalcRow(row));
    row.querySelector('.qty-input').addEventListener('input', () => recalcRow(row));
    row.querySelector('.remove-item').addEventListener('click', () => {
        row.remove();
        calcGrandTotal();
    });

    document.getElementById('itemsContainer').appendChild(row);
    if (data.product_id) recalcRow(row);
}

function recalcRow(row) {
    const sel = row.querySelector('.product-select');
    const qty = parseInt(row.querySelector('.qty-input').value) || 0;
    const opt = sel.options[sel.selectedIndex];
    const harga = opt ? parseFloat(opt.dataset.harga || 0) : 0;
    const subtotal = harga * qty;
    row.querySelector('.subtotal-display').value = formatRp(subtotal);
    row.dataset.subtotal = subtotal;
    calcGrandTotal();
}

function calcGrandTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        total += parseFloat(row.dataset.subtotal || 0);
    });
    document.getElementById('grandTotal').textContent = formatRp(total);
}

document.getElementById('addItem').addEventListener('click', () => addItemRow());

// Add first row on load
addItemRow();
</script>
@endpush