<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Makanan Ringan',  'deskripsi' => 'Aneka makanan ringan dan camilan'],
            ['nama_kategori' => 'Minuman',          'deskripsi' => 'Aneka minuman segar dan kemasan'],
            ['nama_kategori' => 'Alat Tulis',       'deskripsi' => 'Perlengkapan alat tulis kantor dan sekolah'],
            ['nama_kategori' => 'Perlengkapan Sekolah', 'deskripsi' => 'Perlengkapan kebutuhan sekolah'],
            ['nama_kategori' => 'Fotokopi & Cetak', 'deskripsi' => 'Layanan fotokopi dan cetak dokumen'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}