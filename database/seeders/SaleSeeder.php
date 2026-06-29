<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all()->keyBy('id');

        if ($products->isEmpty()) {
            $this->command->warn('Pastikan ProductSeeder sudah dijalankan terlebih dahulu!');
            return;
        }

        // =========================
        // BULAN MEI
        // =========================
        $mei = Carbon::create(null, 5, 1);

        $salesMei = [
            [
                'tanggal' => $mei->copy()->addDays(3)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 2, 'jumlah' => 2],
                    ['product_id' => 5, 'jumlah' => 3],
                    ['product_id' => 10, 'jumlah' => 1],
                ],
            ],
            [
                'tanggal' => $mei->copy()->addDays(11)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 6, 'jumlah' => 2],
                    ['product_id' => 7, 'jumlah' => 1],
                    ['product_id' => 11, 'jumlah' => 2],
                ],
            ],
            [
                'tanggal' => $mei->copy()->addDays(16)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 9, 'jumlah' => 3],
                    ['product_id' => 12, 'jumlah' => 8],
                ],
            ],
            [
                'tanggal' => $mei->copy()->addDays(21)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 1, 'jumlah' => 2],
                    ['product_id' => 3, 'jumlah' => 3],
                    ['product_id' => 5, 'jumlah' => 2],
                ],
            ],
        ];

        // =========================
        // BULAN JUNI
        // =========================
        $juni = Carbon::create(null, 6, 1);

        $salesJuni = [
            [
                'tanggal' => $juni->copy()->addDays(0)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 1, 'jumlah' => 3],
                    ['product_id' => 5, 'jumlah' => 2],
                ],
            ],
            [
                'tanggal' => $juni->copy()->addDays(5)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 3, 'jumlah' => 4],
                    ['product_id' => 6, 'jumlah' => 2],
                ],
            ],
            [
                'tanggal' => $juni->copy()->addDays(8)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 4, 'jumlah' => 2],
                    ['product_id' => 8, 'jumlah' => 3],
                    ['product_id' => 11, 'jumlah' => 1],
                ],
            ],
            [
                'tanggal' => $juni->copy()->addDays(11)->format('Y-m-d'),
                'items' => [
                    ['product_id' => 9, 'jumlah' => 2],
                    ['product_id' => 12, 'jumlah' => 5],
                ],
            ],
        ];

        $allSales = array_merge($salesMei, $salesJuni);

        foreach ($allSales as $data) {

            $sale = Sale::create([
                'tanggal'     => $data['tanggal'],
                'total_harga' => 0,
            ]);

            $totalHarga = 0;

            foreach ($data['items'] as $item) {

                if (!isset($products[$item['product_id']])) {
                    continue;
                }

                $product = $products[$item['product_id']];

                $harga = $product->harga;
                $jumlah = $item['jumlah'];
                $subtotal = $harga * $jumlah;

                $totalHarga += $subtotal;

                SaleDetail::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $product->id,
                    'jumlah'     => $jumlah,
                    'harga'      => $harga,
                    'subtotal'   => $subtotal,
                ]);

                // Kurangi stok
                $product->decrement('stok', $jumlah);

                // Refresh data produk
                $products[$product->id] = $product->fresh();
            }

            $sale->update([
                'total_harga' => $totalHarga,
            ]);
        }

        $this->command->info('✅ SaleSeeder berhasil dijalankan.');
        $this->command->info('Total transaksi: ' . count($allSales));
    }
}