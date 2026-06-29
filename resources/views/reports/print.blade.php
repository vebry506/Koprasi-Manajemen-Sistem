<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->judul }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="p-4">
    <div class="no-print mb-3 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold mb-0">KOPERASI SMK NEGERI 1 KUNINGAN</h5>
        <p class="mb-0 text-muted small">Sistem Informasi Kasir Koperasi</p>
        <hr>
        <h6 class="fw-bold">{{ strtoupper($report->judul) }}</h6>
        <p class="small text-muted mb-0">
            Periode: {{ $report->dari_tanggal->isoFormat('D MMMM YYYY') }}
            s/d {{ $report->sampai_tanggal->isoFormat('D MMMM YYYY') }}
        </p>
        <p class="small text-muted">Dicetak: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }}</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="border rounded p-3 text-center">
                <div class="fw-bold fs-4">{{ $report->total_transaksi }}</div>
                <div class="small text-muted">Total Transaksi</div>
            </div>
        </div>
        <div class="col-6">
            <div class="border rounded p-3 text-center">
                <div class="fw-bold text-success" style="font-size:1.1rem">
                    Rp {{ number_format($report->total_pendapatan, 0, ',', '.') }}
                </div>
                <div class="small text-muted">Total Pendapatan</div>
            </div>
        </div>
    </div>

    @if($report->keterangan)
    <div class="mb-4 p-3 border rounded">
        <strong class="small">Keterangan:</strong>
        <p class="mb-0 small text-muted">{{ $report->keterangan }}</p>
    </div>
    @endif

    <table class="table table-bordered table-sm">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th class="text-end">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report->sales as $i => $sale)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $sale->tanggal->isoFormat('D MMM YYYY') }}</td>
                <td class="text-end fw-semibold">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot class="table-warning fw-bold">
            <tr>
                <td colspan="3" class="text-end">
                    TOTAL
                </td>

                <td class="text-end">
                    Rp {{ number_format($report->total_pendapatan,0,',','.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="row mt-5">
        <div class="col-6">
            <p class="small mb-0">Dibuat oleh: <strong>{{ $report->creator->name }}</strong></p>
        </div>
        <div class="col-6 text-center">
            <p class="mb-0 small">Kuningan, {{ now()->isoFormat('D MMMM YYYY') }}</p>
            <p class="mb-5 small">Pengurus Koperasi</p>
            <p class="mb-0 fw-bold">________________________________</p>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>