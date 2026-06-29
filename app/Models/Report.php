<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'dari_tanggal',
        'sampai_tanggal',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'dari_tanggal'   => 'date',
        'sampai_tanggal' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

public function getSalesAttribute()
{
    return Sale::with('saleDetails.product')
        ->whereBetween('tanggal', [$this->dari_tanggal, $this->sampai_tanggal])
        ->orderBy('tanggal', 'desc')
        ->get();
}

    public function getTotalPendapatanAttribute()
    {
        return Sale::whereBetween('tanggal', [$this->dari_tanggal, $this->sampai_tanggal])
            ->sum('total_harga');
    }

    public function getTotalTransaksiAttribute()
    {
        return Sale::whereBetween('tanggal', [$this->dari_tanggal, $this->sampai_tanggal])
            ->count();
    }
}