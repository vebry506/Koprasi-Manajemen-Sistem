<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'supplier_id',      
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
        'is_konsinyasi',     
    ];

    protected $casts = [
        'harga'         => 'decimal:2',
        'stok'          => 'integer',
        'is_konsinyasi' => 'boolean',  
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);  
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
