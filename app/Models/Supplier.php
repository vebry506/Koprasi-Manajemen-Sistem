<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_supplier',
        'nama_kontak',
        'alamat',
        'no_hp',
        'email',
        'jenis',
        'komisi_persen',
        'keterangan',
    ];

    protected $casts = [
        'komisi_persen' => 'decimal:2',
        'is_konsinyasi' => 'boolean',
    ];

    /**
     * Produk yang dipasok oleh supplier ini.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Hanya produk konsinyasi dari supplier ini.
     */
    public function produkKonsinyasi()
    {
        return $this->hasMany(Product::class)->where('is_konsinyasi', true);
    }

    /**
     * Label badge jenis supplier.
     */
    public function getJenisBadgeAttribute(): string
    {
        return $this->jenis === 'konsinyasi'
            ? '<span class="badge bg-warning-subtle text-warning border border-warning-subtle">Konsinyasi</span>'
            : '<span class="badge bg-info-subtle text-info border border-info-subtle">Reguler</span>';
    }
}
