<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir Sticky Milk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-es pb-32 font-sans text-tinta antialiased"
    x-data="kasir(@js($menu), @js($hariIni), '{{ route('kasir.store') }}')"
>
    {{-- Overlay --}}
    <div
        x-show="sidebarTerbuka"
        x-cloak
        x-on:click="sidebarTerbuka = false"
        x-transition:enter="transition-opacity duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-20 bg-tinta/40"
        aria-hidden="true"
    ></div>

    {{-- Sidebar --}}
    <aside
        x-show="sidebarTerbuka"
        x-cloak
        x-transition:enter="transition-transform duration-200"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-30 flex w-64 flex-col bg-white shadow-xl"
        role="dialog"
        aria-modal="true"
        aria-label="Menu admin"
    >
        <div class="flex items-center justify-between border-b border-tinta/10 px-4 py-4">
            <span class="font-display text-base font-bold">Menu</span>
            <button
                type="button"
                x-on:click="sidebarTerbuka = false"
                aria-label="Tutup menu"
                class="grid h-8 w-8 place-items-center rounded-lg text-tinta/60 hover:bg-es hover:text-tinta"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <ul>
                <li>
                    <a href="/admin" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-tinta hover:bg-es">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 shrink-0 text-tinta/50" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v2.5A2.25 2.25 0 0 0 4.25 9h2.5A2.25 2.25 0 0 0 9 6.75v-2.5A2.25 2.25 0 0 0 6.75 2h-2.5Zm0 9A2.25 2.25 0 0 0 2 13.25v2.5A2.25 2.25 0 0 0 4.25 18h2.5A2.25 2.25 0 0 0 9 15.75v-2.5A2.25 2.25 0 0 0 6.75 11h-2.5Zm9-9A2.25 2.25 0 0 0 11 4.25v2.5A2.25 2.25 0 0 0 13.25 9h2.5A2.25 2.25 0 0 0 18 6.75v-2.5A2.25 2.25 0 0 0 15.75 2h-2.5Zm0 9A2.25 2.25 0 0 0 11 13.25v2.5A2.25 2.25 0 0 0 13.25 18h2.5A2.25 2.25 0 0 0 18 15.75v-2.5A2.25 2.25 0 0 0 15.75 11h-2.5Z" clip-rule="evenodd"/>
                        </svg>
                        Halaman Admin
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <header class="mx-auto flex max-w-5xl items-end justify-between gap-4 px-4 pt-5 pb-4">
        <div class="flex items-end gap-3">
            <button
                type="button"
                x-on:click="sidebarTerbuka = true"
                aria-label="Buka menu"
                class="mb-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl text-tinta hover:bg-tinta/10"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5" aria-hidden="true">
                    <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75ZM2 10a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 10Zm0 5.25a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd"/>
                </svg>
            </button>
            <div>
                <h1 class="font-display text-3xl font-extrabold tracking-tight">Sticky Milk</h1>
                <p class="text-sm text-tinta/70">Kasir</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-sm text-tinta/70">Hari ini</p>
            <p class="font-display text-lg font-bold tabular-nums"
               x-text="hariIni.cup + ' cup, ' + rupiah(hariIni.omzet)"></p>
        </div>
    </header>

    <main class="mx-auto grid max-w-5xl gap-8 px-4 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="min-w-0 space-y-8">
            <section aria-labelledby="judul-menu">
                <h2 id="judul-menu" class="mb-1 font-display text-xl font-bold">Pilih menu</h2>
                <p class="mb-3 text-sm text-tinta/70">
                    Pilih rasa dan ukuran untuk langsung menambah satu cup.
                </p>

                <p x-show="menu.length === 0" class="rounded-2xl bg-white p-4">
                    Belum ada produk. Tambahkan lewat menu Produk di halaman admin.
                </p>

                <div x-show="menu.length > 0" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    <template x-for="varian in menu" :key="varian.nama">
                        <article class="min-w-0 rounded-2xl p-2 sm:p-3" :style="`background:${varian.warna}`">
                            <h3 class="truncate text-center font-display text-sm font-bold sm:text-base" x-text="varian.nama"></h3>

                            <div class="mt-2 grid gap-2">
                                <template x-for="produk in varian.ukuran" :key="produk.id">
                                    <button
                                        type="button"
                                        x-on:click="tambah(produk, varian)"
                                        :aria-label="varian.nama + ' ' + produk.ukuran + ', ' + rupiah(produk.harga)"
                                        :aria-pressed="jumlahDi(produk.id) > 0"
                                        class="relative flex min-h-16 w-full flex-col items-center justify-center gap-0.5 rounded-xl bg-white/90 px-1 py-2 text-center focus-visible:outline-4 focus-visible:outline-offset-2 focus-visible:outline-tinta active:bg-white/70"
                                        :class="jumlahDi(produk.id) > 0 ? 'ring-2 ring-tinta' : ''"
                                    >
                                        <span
                                            x-show="jumlahDi(produk.id) > 0"
                                            x-text="jumlahDi(produk.id)"
                                            class="absolute top-1 right-1 grid h-5 min-w-5 place-items-center rounded-full bg-tinta px-1 text-[10px] font-bold text-white tabular-nums"
                                        ></span>
                                        <template x-if="produk.gambar">
                                            <img
                                                :src="produk.gambar"
                                                alt=""
                                                class="h-12 w-12 rounded-lg object-cover"
                                                loading="lazy"
                                                decoding="async"
                                            >
                                        </template>
                                        <span class="font-display text-sm font-bold" x-text="produk.ukuran"></span>
                                        <span class="text-xs tabular-nums" x-text="rupiah(produk.harga)"></span>
                                    </button>
                                </template>
                            </div>
                        </article>
                    </template>
                </div>
            </section>
        </div>

        <section aria-labelledby="judul-pesanan" class="lg:sticky lg:top-4 lg:self-start">
            <h2 id="judul-pesanan" class="mb-3 font-display text-xl font-bold">Pesanan</h2>

            <div class="rounded-2xl bg-white p-4">
                <p x-show="daftar.length === 0" class="text-tinta/70">
                    Belum ada pesanan. Pilih rasa dan ukuran untuk mulai.
                </p>

                <ul x-show="daftar.length > 0" x-cloak class="divide-y divide-dashed divide-tinta/30">
                    <template x-for="item in daftar" :key="item.id">
                        <li class="flex items-center gap-3 py-3">
                            <span class="h-10 w-2 shrink-0 rounded-full" :style="`background:${item.warna}`"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold" x-text="item.nama + ' ' + item.ukuran"></p>
                                <p class="text-sm tabular-nums text-tinta/70" x-text="rupiah(item.harga * item.qty)"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" x-on:click="ubah(item.id, -1)" aria-label="Kurangi satu"
                                        class="grid h-12 w-12 place-items-center rounded-full bg-es text-2xl font-bold focus-visible:outline-4 focus-visible:outline-tinta">−</button>
                                <span class="w-6 text-center text-lg font-bold tabular-nums" x-text="item.qty"></span>
                                <button type="button" x-on:click="ubah(item.id, 1)" aria-label="Tambah satu"
                                        class="grid h-12 w-12 place-items-center rounded-full bg-es text-2xl font-bold focus-visible:outline-4 focus-visible:outline-tinta">+</button>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </section>
    </main>

    <div class="fixed inset-x-0 bottom-0 bg-tinta text-white">
        <div class="mx-auto max-w-5xl px-4 py-3">
            <p x-show="galat" x-cloak x-text="galat" class="mb-2 rounded-lg bg-white/10 px-3 py-2 text-sm"></p>

            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-white/70" x-text="totalCup + ' cup'"></p>
                    <p class="font-display text-2xl font-extrabold tabular-nums" x-text="rupiah(total)"></p>
                </div>
                <button
                    type="button"
                    x-on:click="bayar()"
                    :disabled="totalCup === 0 || memproses"
                    class="h-14 min-w-36 rounded-full bg-matahari px-8 font-display text-lg font-bold text-tinta focus-visible:outline-4 focus-visible:outline-offset-2 focus-visible:outline-white disabled:opacity-40"
                    x-text="memproses ? 'Menyimpan...' : 'Bayar'"
                ></button>
            </div>
        </div>
    </div>

    <div x-show="nota" x-cloak class="fixed inset-0 z-10 flex items-end bg-tinta/60 sm:items-center sm:justify-center">
        <div class="w-full rounded-t-3xl bg-white p-6 sm:max-w-sm sm:rounded-3xl" role="dialog" aria-modal="true" aria-labelledby="judul-nota">
            <h2 id="judul-nota" class="font-display text-2xl font-extrabold">Pesanan tersimpan</h2>
            <p class="mt-1 text-tinta/70" x-text="nota ? 'Nota ' + nota.no_nota : ''"></p>
            <p class="mt-4 font-display text-4xl font-extrabold tabular-nums" x-text="nota ? rupiah(nota.total) : ''"></p>
            <button
                type="button"
                x-on:click="pesananBaru()"
                class="mt-6 h-14 w-full rounded-full bg-matahari font-display text-lg font-bold text-tinta focus-visible:outline-4 focus-visible:outline-offset-2 focus-visible:outline-tinta"
            >Pesanan baru</button>
        </div>
    </div>
</body>
</html>