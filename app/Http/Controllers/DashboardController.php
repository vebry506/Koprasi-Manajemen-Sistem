<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;  // ← ganti Customer → Supplier    
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk     = Product::count();
        $totalKategori   = Category::count();
        $totalSupplier   = Supplier::count();
        $totalTransaksi  = Sale::count();
        $totalPendapatan = Sale::sum('total_harga');

$recentSales = Sale::latest('id')
    ->take(5)
    ->get();

        return view('dashboard.index', compact(
            'totalProduk',
            'totalKategori',
            'totalSupplier',
            'totalTransaksi',
            'totalPendapatan',
            'recentSales'
        ));
    }
}