<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['varian_rasa', 'ukuran_cup', 'harga', 'gambar'];

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class);
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->varian_rasa.' ('.$this->ukuran_cup.')';
    }
}
