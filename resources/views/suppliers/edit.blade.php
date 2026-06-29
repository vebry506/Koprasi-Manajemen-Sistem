@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}" class="text-decoration-none">Supplier</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-truck me-2 text-warning"></i>Edit Supplier</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Supplier / Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_supplier"
                               class="form-control @error('nama_supplier') is-invalid @enderror"
                               value="{{ old('nama_supplier', $supplier->nama_supplier) }}">
                        @error('nama_supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kontak / PIC</label>
                        <input type="text" name="nama_kontak"
                               class="form-control @error('nama_kontak') is-invalid @enderror"
                               value="{{ old('nama_kontak', $supplier->nama_kontak) }}">
                        @error('nama_kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $supplier->no_hp) }}">
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $supplier->email) }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $supplier->alamat) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Supplier <span class="text-danger">*</span></label>
                            <select name="jenis" id="jenisSelect"
                                    class="form-select @error('jenis') is-invalid @enderror"
                                    onchange="toggleKomisi(this.value)">
                                <option value="konsinyasi" {{ old('jenis', $supplier->jenis) == 'konsinyasi' ? 'selected' : '' }}>Konsinyasi</option>
                                <option value="reguler"    {{ old('jenis', $supplier->jenis) == 'reguler'    ? 'selected' : '' }}>Reguler</option>
                            </select>
                            @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3" id="komisiField"
                             style="{{ old('jenis', $supplier->jenis) == 'konsinyasi' ? '' : 'display:none' }}">
                            <label class="form-label">Komisi Konsinyasi (%)</label>
                            <div class="input-group">
                                <input type="number" name="komisi_persen" step="0.01" min="0" max="100"
                                       class="form-control"
                                       value="{{ old('komisi_persen', $supplier->komisi_persen) }}">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $supplier->keterangan) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-check-lg me-1"></i> Perbarui
                        </button>
                        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleKomisi(val) {
    const field = document.getElementById('komisiField');
    field.style.display = val === 'konsinyasi' ? '' : 'none';
    if (val !== 'konsinyasi') {
        document.querySelector('[name="komisi_persen"]').value = 0;
    }
}
toggleKomisi(document.getElementById('jenisSelect').value);
</script>
@endpush
@endsection
