# Sticky Milk

Aplikasi kasir dan rekap pendapatan untuk Sticky Milk, usaha minuman susu UHT dan creamer di area CFD. Proyek kelompok 3 mata kuliah Pemrograman Web dan Aplikasi, PENS.

## Masalah yang diselesaikan

Pencatatan penjualan dan pengeluaran sebelumnya dilakukan manual, sehingga pemilik sulit melihat laba bersih, rasa yang paling laku, dan hari yang paling ramai. Aplikasi ini mencatat penjualan langsung dari kasir dan membuat rekapnya otomatis.

## Fitur

- **Kasir** (`/kasir`): pilih rasa dan ukuran cup, lihat gambar produk, atur jumlah, tekan Bayar. Nomor nota dibuat otomatis dan harga dihitung di server.
- **Riwayat Penjualan**: daftar penjualan dengan pencarian nomor nota, filter tanggal, rasa, dan ukuran.
- **Master Data**: kelola produk (rasa, ukuran, harga, dan gambar) dan pengeluaran.
- **Rekap**: laba kotor, biaya operasional, laba bersih, hari paling ramai, omzet per hari, cup per ukuran, dan rasa terlaris, dengan filter tanggal.

## Teknologi

Laravel, Filament, Livewire, Tailwind CSS, Alpine.js, SQLite.

## Struktur data

Tiga tabel utama: `produk`, `penjualan`, `pengeluaran`. Satu produk memiliki banyak baris penjualan.

## Cara menjalankan

Kebutuhan: PHP 8.3 atau lebih baru, Composer, Node.js.

```bash
git clone https://github.com/irdhof995-glitch/sticky-milk.git
cd <sticky-milk>
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Pastikan `.env` berisi `APP_NAME="Sticky Milk"` dan `DB_CONNECTION=sqlite`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Seeder mengisi 5 rasa dengan 3 ukuran, penjualan 14 hari terakhir, dan pengeluaran contoh. Semua data adalah data samaran.

## Akun contoh

| Email | Kata sandi |
|---|---|
| pemilik@stickymilk.test | password |

Akun ini hanya untuk pengembangan. Ganti kata sandinya bila aplikasi dipakai sungguhan.

## Anggota kelompok 3

| Nama | NRP | Peran |
|---|---|---|
| Muhammad Rafa Ausathur Rahman | 2424600003 | Koordinator Mitra |
| Irdho Fibra Ardana | 2424600027 | Pencatat Lapangan |
| Raffi Muafa Irawan | 2424600019 | Pengembang Utama |
| Nizar Fajri Amanah | 2424600017 | Pengembang Antarmuka dan Pengujian | 