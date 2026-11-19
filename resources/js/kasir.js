export default function kasir(menu, hariIni, urlSimpan) {
    return {
        menu,
        hariIni,
        urlSimpan,
        varianAktif: null,
        keranjang: {},
        memproses: false,
        galat: '',
        nota: null,

        get daftar() {
            return Object.values(this.keranjang);
        },

        get totalCup() {
            return this.daftar.reduce((n, item) => n + item.qty, 0);
        },

        get total() {
            return this.daftar.reduce((n, item) => n + item.qty * item.harga, 0);
        },

        rupiah(angka) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
        },

        pilihVarian(indeks) {
            this.varianAktif = this.varianAktif === indeks ? null : indeks;
        },

        jumlahDi(idProduk) {
            return this.keranjang[idProduk] ? this.keranjang[idProduk].qty : 0;
        },

        tambah(produk, varian) {
            const ada = this.keranjang[produk.id];

            if (ada) {
                ada.qty++;
                return;
            }

            this.keranjang[produk.id] = {
                id: produk.id,
                nama: varian.nama,
                ukuran: produk.ukuran,
                harga: produk.harga,
                warna: varian.warna,
                qty: 1,
            };
        },

        ubah(idProduk, selisih) {
            const item = this.keranjang[idProduk];

            if (!item) {
                return;
            }

            item.qty += selisih;

            if (item.qty <= 0) {
                delete this.keranjang[idProduk];
            }
        },

        async bayar() {
            if (this.totalCup === 0 || this.memproses) {
                return;
            }

            this.galat = '';
            this.memproses = true;

            try {
                const respons = await fetch(this.urlSimpan, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        items: this.daftar.map((item) => ({
                            produk_id: item.id,
                            jumlah: item.qty,
                        })),
                    }),
                });

                if (respons.status === 401 || respons.status === 419) {
                    this.galat = 'Sesi sudah habis. Muat ulang halaman dan masuk lagi. Pesanan di layar belum tersimpan.';
                    return;
                }

                if (!respons.ok) {
                    throw new Error('gagal');
                }

                const data = await respons.json();

                this.nota = data;
                this.hariIni = data.hari_ini;
                this.keranjang = {};
            } catch (e) {
                this.galat = 'Pesanan belum tersimpan. Periksa sinyal, lalu tekan Bayar lagi.';
            } finally {
                this.memproses = false;
            }
        },

        pesananBaru() {
            this.nota = null;
            this.varianAktif = null;
        },
    };
}