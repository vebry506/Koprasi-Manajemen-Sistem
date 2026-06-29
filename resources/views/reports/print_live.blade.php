<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            font-family:'Segoe UI',sans-serif;
            font-size:14px;
        }

        @media print{
            .no-print{
                display:none !important;
            }
        }

        table th,
        table td{
            vertical-align:middle;
        }
    </style>
</head>
<body class="p-4">

    <div class="no-print mb-3 d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success btn-sm">
            <i class="bi bi-printer me-1"></i>
            Cetak
        </button>

        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">
            Tutup
        </button>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold mb-0">
            KOPERASI SMK NEGERI 1 KUNINGAN
        </h5>

        <p class="mb-0 text-muted small">
            Sistem Informasi Kasir Koperasi
        </p>

        <hr>

        <h6 class="fw-bold">
            LAPORAN PENJUALAN
        </h6>

        @if(request('dari_tanggal') || request('sampai_tanggal'))
            <p class="mb-1">
                Periode :
                {{ request('dari_tanggal') ?: '-' }}
                s/d
                {{ request('sampai_tanggal') ?: '-' }}
            </p>
        @else
            <p class="mb-1">
                Semua Periode
            </p>
        @endif

        <small class="text-muted">
            Dicetak :
            {{ now()->isoFormat('D MMMM YYYY, HH:mm') }}
        </small>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <div class="border rounded p-3 text-center">
                <h3 class="fw-bold mb-0">
                    {{ $totalTransaksi }}
                </h3>
                <small class="text-muted">
                    Total Transaksi
                </small>
            </div>
        </div>

        <div class="col-6">
            <div class="border rounded p-3 text-center">
                <h4 class="fw-bold text-success mb-0">
                    Rp {{ number_format($totalPendapatan,0,',','.') }}
                </h4>

                <small class="text-muted">
                    Total Pendapatan
                </small>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-sm">
        <thead class="table-dark">
            <tr>
                <th width="50">No</th>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th class="text-end">Total Harga</th>
            </tr>
        </thead>

        <tbody>

        @forelse($sales as $i => $sale)

            <tr>
                <td>{{ $i+1 }}</td>

                <td>
                    #{{ str_pad($sale->id,5,'0',STR_PAD_LEFT) }}
                </td>

                <td>
                    {{ $sale->tanggal->isoFormat('D MMM YYYY') }}
                </td>

                <td class="text-end">
                    Rp {{ number_format($sale->total_harga,0,',','.') }}
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="4" class="text-center">
                    Tidak ada data transaksi.
                </td>
            </tr>

        @endforelse

        </tbody>

        @if($sales->count())

        <tfoot class="table-warning">
            <tr>
                <th colspan="3" class="text-end">
                    TOTAL
                </th>

                <th class="text-end">
                    Rp {{ number_format($totalPendapatan,0,',','.') }}
                </th>
            </tr>
        </tfoot>

        @endif

    </table>

    <div class="row mt-5">
        <div class="col-6">
            <small>
                Dicetak oleh :
                <strong>{{ auth()->user()->name }}</strong>
            </small>
        </div>

        <div class="col-6 text-center">
            <small>
                Kuningan,
                {{ now()->isoFormat('D MMMM YYYY') }}
            </small>

            <br><br><br>

            <strong>
                ______________________
            </strong>
        </div>
    </div>

</body>
</html>