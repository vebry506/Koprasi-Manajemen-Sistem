<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        if (!$admin) {
            $this->command->warn('Pastikan UserSeeder sudah dijalankan dulu!');
            return;
        }

        $bulanLalu     = Carbon::now()->subMonth();
        $bulanSekarang = Carbon::now();

        $reports = [
            // Laporan bulan lalu — full bulan
            [
                'judul'          => 'Laporan Penjualan Bulan ' . $bulanLalu->isoFormat('MMMM YYYY'),
                'dari_tanggal'   => $bulanLalu->copy()->startOfMonth()->format('Y-m-d'),
                'sampai_tanggal' => $bulanLalu->copy()->endOfMonth()->format('Y-m-d'),
                'keterangan'     => 'Rekap penjualan koperasi selama bulan ' . $bulanLalu->isoFormat('MMMM YYYY') . '. Laporan ini mencakup seluruh transaksi dari tanggal 1 hingga akhir bulan.',
                'created_by'     => $admin->id,
            ],
            
        ];

        foreach ($reports as $report) {
            Report::create($report);
        }

        $this->command->info('✅ ReportSeeder: ' . count($reports) . ' laporan berhasil dibuat.');
    }
}