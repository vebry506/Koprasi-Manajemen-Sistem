<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [

            [
                'nama_supplier'  => 'UD. Berkah Sembako',
                'nama_kontak'    => 'Siti Rahayu',
                'alamat'         => 'Jl. Pasar Baru No. 12, Kuningan',
                'no_hp'          => '082345678902',
                'email'          => 'berkah.sembako@email.com',
                'jenis'          => 'reguler',
                'komisi_persen'  => 0.00,
                'keterangan'     => 'Supplier kebutuhan pokok dan kebutuhan koperasi.',
            ],

            [
                'nama_supplier' => 'Unit Fotokopi Koperasi',
                'nama_kontak' => 'Petugas Koperasi',
                'alamat' => 'SMKN 1 Kuningan',
                'no_hp' => '081234567890',
                'email' => null,
                'jenis' => 'reguler',
                'komisi_persen' => 0,
                'keterangan' => 'Layanan fotokopi dan print koperasi.',
            ],

            [
                'nama_supplier'  => 'Toko Alat Tulis Maju',
                'nama_kontak'    => 'Hendra Wijaya',
                'alamat'         => 'Jl. Siliwangi No. 8, Kuningan',
                'no_hp'          => '083456789003',
                'email'          => null,
                'jenis'          => 'konsinyasi',
                'komisi_persen'  => 10.00,
                'keterangan'     => 'Konsinyasi alat tulis dan perlengkapan sekolah.',
            ],

            [
                'nama_supplier'  => 'Titipan Siswa & UMKM Sekolah',
                'nama_kontak'    => 'Rina Apriani',
                'alamat'         => 'SMKN 1 Kuningan',
                'no_hp'          => '081398765432',
                'email'          => null,
                'jenis'          => 'konsinyasi',
                'komisi_persen'  => 15.00,
                'keterangan'     => 'Produk titipan dari siswa, alumni, dan UMKM sekitar sekolah.',
            ],

        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}