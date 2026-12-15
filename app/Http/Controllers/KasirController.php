<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KasirController extends Controller
{
    private const URUTAN_UKURAN = ['Small' => 1, 'Medium' => 2, 'Jumbo' => 3];

    private const WARNA_RASA = [
        'original' => '#e4edf1',
        'cokelat' => '#d2a98a',
        'coklat' => '#d2a98a',
        'taro' => '#cdbdeb',
        'matcha' => '#b7d79b',
        'stroberi' => '#f6aebb',
    ];

    private const WARNA_CADANGAN = ['#f5d6a0', '#a9d8d3', '#e7b9d8', '#c4d6f0'];

    public function index(): View
    {
        $menu = Cache::remember('kasir_menu_produk', now()->addMinutes(30), fn () => Produk::orderBy('varian_rasa')->get())
            ->groupBy('varian_rasa')
            ->values()
            ->map(function ($kelompok, $indeks) {
                $nama = $kelompok->first()->varian_rasa;

                return [
                    'nama' => $nama,
                    'warna' => $this->warnaRasa($nama, $indeks),
                    'ukuran' => $kelompok
                        ->sortBy(fn ($produk) => self::URUTAN_UKURAN[$produk->ukuran_cup] ?? 9)
                        ->map(fn ($produk) => [
                            'id' => $produk->id,
                            'ukuran' => $produk->ukuran_cup,
                            'harga' => $produk->harga,
                            'gambar' => $produk->gambar
                                ? Storage::disk('public')->url($produk->gambar)
                                : null,
                        ])
                        ->values(),
                ];
            })
            ->values();

        return view('kasir', [
            'menu' => $menu,
            'hariIni' => $this->ringkasanHariIni(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.produk_id' => ['required', 'integer', 'exists:produk,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $jumlahPerProduk = collect($data['items'])
            ->groupBy('produk_id')
            ->map(fn ($kelompok) => $kelompok->sum('jumlah'));

        $produk = Produk::whereIn('id', $jumlahPerProduk->keys())->get()->keyBy('id');

        $hasil = DB::transaction(function () use ($jumlahPerProduk, $produk) {
            $tanggal = today();

            $urutan = Penjualan::whereDate('tanggal', $tanggal)
                ->distinct()
                ->count('no_nota') + 1;

            $noNota = 'SM-'.$tanggal->format('ymd').'-'.str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
            $total = 0;

            foreach ($jumlahPerProduk as $idProduk => $jumlah) {
                $item = $produk[$idProduk];
                $subtotal = $item->harga * $jumlah;
                $total += $subtotal;

                Penjualan::create([
                    'no_nota' => $noNota,
                    'produk_id' => $item->id,
                    'jumlah_cup' => $jumlah,
                    'harga_satuan' => $item->harga,
                    'total_harga' => $subtotal,
                    'tanggal' => $tanggal->toDateString(),
                ]);
            }

            return ['no_nota' => $noNota, 'total' => $total];
        });

        return response()->json($hasil + ['hari_ini' => $this->ringkasanHariIni()], 201);
    }

    private function ringkasanHariIni(): array
    {
        $ringkasan = Penjualan::whereDate('tanggal', today())
            ->selectRaw('COALESCE(SUM(jumlah_cup), 0) as cup, COALESCE(SUM(total_harga), 0) as omzet')
            ->first();

        return [
            'cup' => (int) $ringkasan->cup,
            'omzet' => (int) $ringkasan->omzet,
        ];
    }

    private function warnaRasa(string $nama, int $indeks): string
    {
        $kecil = mb_strtolower($nama);

        foreach (self::WARNA_RASA as $kata => $warna) {
            if (str_contains($kecil, $kata)) {
                return $warna;
            }
        }

        return self::WARNA_CADANGAN[$indeks % count(self::WARNA_CADANGAN)];
    }
}
