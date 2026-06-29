<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleDetail;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
         $sales = Sale::orderByDesc('tanggal')->orderByDesc('id') ->paginate(10);    
        $totalTransaksi = Sale::count();
        $totalPendapatan = Sale::sum('total_harga');
        $transaksiHariIni = Sale::whereDate('tanggal', today())->count();

        return view('sales.index', compact(
            'sales',
            'totalTransaksi',
            'totalPendapatan',
            'transaksiHariIni'
        ));
    }

    public function create()
    {
        $products = Product::with('category')
            ->where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('sales.create', compact('products'));
    }

    public function store(StoreSaleRequest $request)
    {
        DB::beginTransaction();

        try {
            $sale = Sale::create([
                'tanggal'     => $request->tanggal,
                'total_harga' => 0,
            ]);

            $totalHarga = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stok < $item['jumlah']) {
                    DB::rollBack();

                    return back()->withInput()->with(
                        'error',
                        "Stok produk '{$product->nama_produk}' tidak mencukupi. Stok tersedia: {$product->stok}"
                    );
                }

                $subtotal = $item['jumlah'] * $product->harga;
                $totalHarga += $subtotal;

                SaleDetail::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'jumlah'     => $item['jumlah'],
                    'harga'      => $product->harga,
                    'subtotal'   => $subtotal,
                ]);

                $product->decrement('stok', $item['jumlah']);
            }

            $sale->update([
                'total_harga' => $totalHarga,
            ]);

            DB::commit();

            return redirect()
                ->route('sales.show', $sale)
                ->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['saleDetails.product.category']);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load(['saleDetails.product']);

        $products = Product::with('category')
            ->orderBy('nama_produk')
            ->get();

        return view('sales.edit', compact('sale', 'products'));
    }

    public function update(UpdateSaleRequest $request, Sale $sale)
    {
        DB::beginTransaction();

        try {
            // Kembalikan stok lama
            foreach ($sale->saleDetails as $detail) {
                $detail->product->increment('stok', $detail->jumlah);
            }

            $sale->saleDetails()->delete();

            $totalHarga = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stok < $item['jumlah']) {
                    DB::rollBack();

                    return back()->withInput()->with(
                        'error',
                        "Stok produk '{$product->nama_produk}' tidak mencukupi. Stok tersedia: {$product->stok}"
                    );
                }

                $subtotal = $item['jumlah'] * $product->harga;
                $totalHarga += $subtotal;

                SaleDetail::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'jumlah'     => $item['jumlah'],
                    'harga'      => $product->harga,
                    'subtotal'   => $subtotal,
                ]);

                $product->decrement('stok', $item['jumlah']);
            }

            $sale->update([
                'tanggal'     => $request->tanggal,
                'total_harga' => $totalHarga,
            ]);

            DB::commit();

            return redirect()
                ->route('sales.show', $sale)
                ->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Sale $sale)
    {
        DB::beginTransaction();

        try {
            foreach ($sale->saleDetails as $detail) {
                $detail->product->increment('stok', $detail->jumlah);
            }

            $sale->saleDetails()->delete();
            $sale->delete();

            DB::commit();

            return redirect()
                ->route('sales.index')
                ->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Terjadi kesalahan: ' . $e->getMessage()
            );
        }
    }
}