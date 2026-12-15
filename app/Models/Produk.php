<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['varian_rasa', 'ukuran_cup', 'harga', 'gambar'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('kasir_menu_produk'));
        static::deleted(fn () => Cache::forget('kasir_menu_produk'));
    }

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class);
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->varian_rasa.' ('.$this->ukuran_cup.')';
    }
}
