<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'no_nota',
        'produk_id',
        'jumlah_cup',
        'harga_satuan',
        'total_harga',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}