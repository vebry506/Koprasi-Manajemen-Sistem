@extends('layouts.app')

@section('title', 'Buat Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('reports.index') }}" class="text-decoration-none">Laporan</a>
    </li>
    <li class="breadcrumb-item active">Buat Laporan</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-plus-circle me-2 text-success"></i>Buat Laporan Baru
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('reports.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                        <input type="text" name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Contoh: Laporan Penjualan Bulan Januari 2025">
                        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Dari Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="dari_tanggal"
                                   class="form-control @error('dari_tanggal') is-invalid @enderror"
                                   value="{{ old('dari_tanggal') }}">
                            @error('dari_tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sampai Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="sampai_tanggal"
                                   class="form-control @error('sampai_tanggal') is-invalid @enderror"
                                   value="{{ old('sampai_tanggal') }}">
                            @error('sampai_tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Catatan atau keterangan tambahan untuk laporan ini...">{{ old('keterangan') }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i> Simpan Laporan
                        </button>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection