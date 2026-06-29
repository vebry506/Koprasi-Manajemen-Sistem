<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $makanan      = Category::where('nama_kategori', 'Makanan Ringan')->first()->id;
        $minuman      = Category::where('nama_kategori', 'Minuman')->first()->id;
        $alatTulis    = Category::where('nama_kategori', 'Alat Tulis')->first()->id;
        $perlengkapan = Category::where('nama_kategori', 'Perlengkapan Sekolah')->first()->id;
        $fotokopi     = Category::where('nama_kategori', 'Fotokopi & Cetak')->first()->id;

        // Supplier
        $sembako    = Supplier::where('nama_supplier', 'UD. Berkah Sembako')->first()->id;
        $atk        = Supplier::where('nama_supplier', 'Toko Alat Tulis Maju')->first()->id;
        $fotokopiSp = Supplier::where('nama_supplier', 'Unit Fotokopi Koperasi')->first()->id;
        $titipan    = Supplier::where('nama_supplier', 'Titipan Siswa & UMKM Sekolah')->first()->id;

        $products = [

            /*
            |--------------------------------------------------------------------------
            | MAKANAN REGULER
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => $makanan,
                'supplier_id' => $sembako,
                'nama_produk' => 'Chitato Ayam Bakar',
                'harga' => 3000,
                'stok' => 50,
                'deskripsi' => 'Snack kentang rasa ayam bakar',
            ],

            [
                'category_id' => $makanan,
                'supplier_id' => $sembako,
                'nama_produk' => 'Oreo Original',
                'harga' => 3500,
                'stok' => 40,
                'deskripsi' => 'Biskuit coklat krim',
            ],

            [
                'category_id' => $makanan,
                'supplier_id' => $sembako,
                'nama_produk' => 'Indomie Goreng',
                'harga' => 3500,
                'stok' => 100,
                'deskripsi' => 'Mie instan rasa goreng',
            ],

            /*
            |--------------------------------------------------------------------------
            | MAKANAN KONSINYASI (TITIPAN SISWA/UMKM)
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => $makanan,
                'supplier_id' => $titipan,
                'nama_produk' => 'Donat Kentang Homemade',
                'harga' => 5000,
                'stok' => 25,
                'deskripsi' => 'Donat kentang buatan siswa, sistem titip jual (konsinyasi).',
            ],

            [
                'category_id' => $makanan,
                'supplier_id' => $titipan,
                'nama_produk' => 'Keripik Pisang Coklat',
                'harga' => 7000,
                'stok' => 20,
                'deskripsi' => 'Keripik pisang produksi UMKM sekitar sekolah (konsinyasi).',
            ],

            /*
            |--------------------------------------------------------------------------
            | MINUMAN
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => $minuman,
                'supplier_id' => $sembako,
                'nama_produk' => 'Aqua 600ml',
                'harga' => 3000,
                'stok' => 80,
                'deskripsi' => 'Air mineral 600ml',
            ],

            [
                'category_id' => $minuman,
                'supplier_id' => $sembako,
                'nama_produk' => 'Teh Botol Sosro',
                'harga' => 4000,
                'stok' => 60,
                'deskripsi' => 'Teh manis dalam botol',
            ],

            [
                'category_id' => $minuman,
                'supplier_id' => $sembako,
                'nama_produk' => 'Pocari Sweat 350ml',
                'harga' => 5000,
                'stok' => 45,
                'deskripsi' => 'Minuman isotonik',
            ],

            /*
            |--------------------------------------------------------------------------
            | ALAT TULIS
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => $alatTulis,
                'supplier_id' => $atk,
                'nama_produk' => 'Pulpen Pilot',
                'harga' => 5000,
                'stok' => 30,
                'deskripsi' => 'Pulpen ballpoint hitam',
            ],

            [
                'category_id' => $alatTulis,
                'supplier_id' => $atk,
                'nama_produk' => 'Pensil 2B Faber',
                'harga' => 3000,
                'stok' => 50,
                'deskripsi' => 'Pensil 2B untuk menggambar',
            ],

            [
                'category_id' => $alatTulis,
                'supplier_id' => $atk,
                'nama_produk' => 'Penggaris 30cm',
                'harga' => 4000,
                'stok' => 25,
                'deskripsi' => 'Penggaris plastik 30 cm',
            ],

            /*
            |--------------------------------------------------------------------------
            | PERLENGKAPAN SEKOLAH
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => $perlengkapan,
                'supplier_id' => $atk,
                'nama_produk' => 'Buku Tulis 40 Lembar',
                'harga' => 4000,
                'stok' => 70,
                'deskripsi' => 'Buku tulis 40 lembar',
            ],

            [
                'category_id' => $perlengkapan,
                'supplier_id' => $atk,
                'nama_produk' => 'Map Plastik',
                'harga' => 2500,
                'stok' => 35,
                'deskripsi' => 'Map plastik bening',
            ],

            /*
            |--------------------------------------------------------------------------
            | FOTOKOPI
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => $fotokopi,
                'supplier_id' => $fotokopiSp,
                'nama_produk' => 'Fotokopi A4 (per lembar)',
                'harga' => 500,
                'stok' => 500,
                'deskripsi' => 'Layanan fotokopi kertas A4.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}