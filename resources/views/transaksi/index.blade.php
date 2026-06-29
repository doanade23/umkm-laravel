@extends('layouts.app')

@section('title', 'Transaksi')
@section('page-title', 'Transaksi')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div>
        <h2 class="font-display text-2xl font-semibold text-ink">Transaksi Penjualan</h2>
        <p class="text-sm text-stone-500 mt-1">Tambah beberapa produk sekaligus dalam satu transaksi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6"
         x-data="{
            /* Daftar semua produk dari server */
            semuaProduk: {{ $produk->map(fn($p) => [
                'id'    => $p->id_produk,
                'nama'  => $p->nama_produk,
                'harga' => (float) $p->harga,
                'stok'  => $p->stok,
            ])->values()->toJson() }},

            /* Keranjang belanja */
            keranjang: [],

            /* Produk yang sedang dipilih di dropdown */
            produkDipilih: '',
            jumlahInput: 1,

            /* Produk yang tersedia (belum ada di keranjang & masih ada stok) */
            get produkTersedia() {
                const idsKeranjang = this.keranjang.map(k => k.id);
                return this.semuaProduk.filter(p => !idsKeranjang.includes(p.id));
            },

            get produkObjek() {
                return this.semuaProduk.find(p => p.id == this.produkDipilih) ?? null;
            },

            get totalBelanja() {
                return this.keranjang.reduce((sum, item) => sum + item.subtotal, 0);
            },

            get keranjangKosong() {
                return this.keranjang.length === 0;
            },

            tambahKeKeranjang() {
                if (!this.produkObjek) return;
                const jumlah = parseInt(this.jumlahInput);
                if (jumlah < 1 || jumlah > this.produkObjek.stok) return;

                this.keranjang.push({
                    id:       this.produkObjek.id,
                    nama:     this.produkObjek.nama,
                    harga:    this.produkObjek.harga,
                    stok:     this.produkObjek.stok,
                    jumlah:   jumlah,
                    subtotal: this.produkObjek.harga * jumlah,
                });

                this.produkDipilih = '';
                this.jumlahInput   = 1;
            },

            hapusDariKeranjang(index) {
                this.keranjang.splice(index, 1);
            },

            ubahJumlah(index, jumlahBaru) {
                const item = this.keranjang[index];
                if (!item) return;
                const j = parseInt(jumlahBaru);
                if (j < 1 || j > item.stok) return;
                item.jumlah   = j;
                item.subtotal = item.harga * j;
            },

            formatRupiah(angka) {
                return 'Rp' + angka.toLocaleString('id-ID');
            }
         }">

        {{-- ===== FORM TAMBAH ITEM ===== --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Panel pilih produk --}}
            <div class="bg-white border border-stone-200 rounded-2xl p-5">
                <h3 class="font-semibold text-sm text-ink mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-terracotta-600 text-white text-xs flex items-center justify-center font-bold">1</span>
                    Pilih Produk
                </h3>

                @if ($produk->isEmpty())
                    <div class="text-center py-6">
                        <div class="text-4xl mb-2">📦</div>
                        <p class="text-sm text-stone-400">Tidak ada produk dengan stok tersedia.</p>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('produk.create') }}" class="inline-block mt-3 text-sm font-medium text-terracotta-600">
                                Tambah produk →
                            </a>
                        @endif
                    </div>
                @else
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-stone-600 mb-1.5">Produk</label>
                            <select x-model="produkDipilih"
                                    class="w-full px-3 py-2.5 rounded-xl border border-stone-200 bg-white text-sm
                                           focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                                <option value="">— Pilih produk —</option>
                                <template x-for="p in produkTersedia" :key="p.id">
                                    <option :value="p.id" x-text="p.nama + ' (stok: ' + p.stok + ')'"></option>
                                </template>
                            </select>
                        </div>

                        {{-- Info harga produk terpilih --}}
                        <div x-show="produkObjek" x-cloak
                             class="px-3 py-2 rounded-xl bg-terracotta-50 border border-terracotta-100 text-xs text-terracotta-700">
                            <span class="font-medium" x-text="produkObjek ? produkObjek.nama : ''"></span>
                            &mdash;
                            <span x-text="produkObjek ? formatRupiah(produkObjek.harga) + ' / pcs' : ''"></span>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-stone-600 mb-1.5">Jumlah</label>
                            <input type="number" x-model.number="jumlahInput" min="1"
                                   :max="produkObjek ? produkObjek.stok : 99"
                                   class="w-full px-3 py-2.5 rounded-xl border border-stone-200 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                            <p x-show="produkObjek && jumlahInput > produkObjek.stok" x-cloak
                               class="text-xs text-red-500 mt-1">
                                Melebihi stok tersedia.
                            </p>
                        </div>

                        {{-- Preview subtotal --}}
                        <div x-show="produkObjek && jumlahInput >= 1" x-cloak
                             class="flex justify-between text-sm font-semibold text-ink bg-stone-50 px-3 py-2.5 rounded-xl">
                            <span>Subtotal</span>
                            <span x-text="produkObjek ? formatRupiah(produkObjek.harga * jumlahInput) : ''"></span>
                        </div>

                        <button type="button"
                                @click="tambahKeKeranjang"
                                :disabled="!produkObjek || jumlahInput < 1 || (produkObjek && jumlahInput > produkObjek.stok)"
                                :class="(!produkObjek || jumlahInput < 1) ? 'opacity-40 cursor-not-allowed' : 'hover:bg-terracotta-700 active:scale-[0.99]'"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- ===== KERANJANG + CHECKOUT ===== --}}
        <div class="lg:col-span-3 space-y-4">

            {{-- Keranjang Belanja --}}
            <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                    <h3 class="font-semibold text-sm text-ink flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-terracotta-600 text-white text-xs flex items-center justify-center font-bold">2</span>
                        Keranjang Belanja
                    </h3>
                    <span class="text-xs font-medium text-stone-400"
                          x-text="keranjang.length + ' item'"></span>
                </div>

                {{-- Kosong --}}
                <div x-show="keranjangKosong" class="px-5 py-12 text-center">
                    <div class="text-4xl mb-3">🛒</div>
                    <p class="text-sm text-stone-400 font-medium">Keranjang masih kosong</p>
                    <p class="text-xs text-stone-400 mt-1">Pilih produk di sebelah kiri untuk menambahkan</p>
                </div>

                {{-- Isi keranjang --}}
                <div x-show="!keranjangKosong" x-cloak>
                    <ul class="divide-y divide-stone-100">
                        <template x-for="(item, index) in keranjang" :key="index">
                            <li class="px-5 py-3.5 flex items-center gap-3">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-ink truncate" x-text="item.nama"></p>
                                    <p class="text-xs text-stone-400 mt-0.5" x-text="formatRupiah(item.harga) + ' / pcs'"></p>
                                </div>

                                {{-- Kontrol jumlah --}}
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            @click="ubahJumlah(index, item.jumlah - 1)"
                                            :disabled="item.jumlah <= 1"
                                            class="w-7 h-7 rounded-lg border border-stone-200 flex items-center justify-center text-stone-600 hover:bg-stone-100 transition disabled:opacity-30">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                                    </button>
                                    <span class="w-8 text-center text-sm font-semibold text-ink tabular-nums" x-text="item.jumlah"></span>
                                    <button type="button"
                                            @click="ubahJumlah(index, item.jumlah + 1)"
                                            :disabled="item.jumlah >= item.stok"
                                            class="w-7 h-7 rounded-lg border border-stone-200 flex items-center justify-center text-stone-600 hover:bg-stone-100 transition disabled:opacity-30">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    </button>
                                </div>

                                <p class="text-sm font-bold text-ink tabular-nums w-24 text-right shrink-0"
                                   x-text="formatRupiah(item.subtotal)"></p>

                                <button type="button" @click="hapusDariKeranjang(index)"
                                        class="p-1.5 rounded-lg text-stone-400 hover:bg-red-50 hover:text-red-500 transition shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </li>
                        </template>
                    </ul>

                    {{-- Total & Checkout --}}
                    <div class="px-5 py-4 bg-stone-50 border-t border-stone-100">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm font-medium text-stone-600">Total Pembayaran</span>
                            <span class="font-display text-2xl font-semibold text-ink tabular-nums"
                                  x-text="formatRupiah(totalBelanja)"></span>
                        </div>

                        {{-- Form submit (items dikirim sebagai array tersembunyi) --}}
                        <form method="POST" action="{{ route('transaksi.store') }}" x-ref="formTransaksi">
                            @csrf
                            <template x-for="(item, index) in keranjang" :key="index">
                                <span>
                                    <input type="hidden" :name="'items[' + index + '][produk_id]'" :value="item.id">
                                    <input type="hidden" :name="'items[' + index + '][jumlah]'" :value="item.jumlah">
                                </span>
                            </template>

                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.876-4.797 2.182-7.43.075-.64-.42-1.198-1.066-1.198H5.378M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                                </svg>
                                Proses Transaksi
                                <span x-text="'(' + keranjang.length + ' item)'"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ===== RIWAYAT TRANSAKSI ===== --}}
            <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                    <h3 class="font-semibold text-sm text-ink">Riwayat Transaksi</h3>
                    <span class="text-xs text-stone-400">
                        {{ auth()->user()->isKasir() ? 'Transaksi Anda' : 'Semua kasir' }}
                    </span>
                </div>

                @if ($riwayat->isEmpty())
                    <div class="px-5 py-10 text-center text-sm text-stone-400">
                        Belum ada transaksi tercatat.
                    </div>
                @else
                    <ul class="divide-y divide-stone-100">
                        @foreach ($riwayat as $t)
                            <li class="px-5 py-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-ink">#{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}</p>
                                        <p class="text-xs text-stone-400 mt-0.5">
                                            {{ $t->tanggal->translatedFormat('d M Y, H:i') }}
                                            &middot; {{ $t->user->name ?? '—' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <p class="text-sm font-bold text-ink tabular-nums">Rp{{ number_format($t->total, 0, ',', '.') }}</p>
                                        <a href="{{ route('struk.show', $t) }}" target="_blank"
                                           class="text-xs font-medium text-terracotta-600 bg-terracotta-50 hover:bg-terracotta-100 px-2.5 py-1 rounded-lg transition">
                                            🖨️ Struk
                                        </a>
                                    </div>
                                </div>
                                {{-- Item dalam transaksi --}}
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($t->detail as $d)
                                        <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full bg-stone-100 text-stone-600">
                                            {{ $d->produk->nama_produk ?? 'Produk dihapus' }}
                                            <span class="ml-1 font-semibold">×{{ $d->jumlah }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    @if ($riwayat->hasPages())
                        <div class="px-5 py-4 border-t border-stone-100">
                            {{ $riwayat->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div>
        <h2 class="font-display text-2xl font-semibold text-ink">Transaksi Penjualan</h2>
        <p class="text-sm text-stone-500 mt-1">Catat penjualan baru dan lihat riwayat transaksi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Form transaksi baru --}}
        <div class="lg:col-span-2">
            <div class="bg-white border border-stone-200 rounded-2xl p-6 lg:sticky lg:top-24"
                 x-data="{
                    produkList: {{ $produk->map(fn($p) => ['id' => $p->id_produk, 'nama' => $p->nama_produk, 'harga' => (float) $p->harga, 'stok' => $p->stok])->values()->toJson() }},
                    produkId: '',
                    jumlah: 1,
                    get produkTerpilih() { return this.produkList.find(p => p.id == this.produkId) ?? null },
                    get subtotal() { return this.produkTerpilih ? this.produkTerpilih.harga * this.jumlah : 0 },
                    get melebihiStok() { return this.produkTerpilih ? this.jumlah > this.produkTerpilih.stok : false }
                 }">
                <h3 class="font-semibold text-sm text-ink mb-5">Catat Penjualan Baru</h3>

                @if ($produk->isEmpty())
                    <div class="text-center py-8">
                        <p class="text-sm text-stone-400">Tidak ada produk dengan stok tersedia.</p>
                        <a href="{{ route('produk.create') }}" class="inline-block mt-3 text-sm font-medium text-terracotta-600 hover:text-terracotta-700">Tambah produk →</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('transaksi.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="produk" class="block text-sm font-medium text-stone-700 mb-1.5">Pilih Produk</label>
                            <select id="produk" name="produk" x-model="produkId" required
                                    class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm
                                           focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                                <option value="" disabled selected>— Pilih produk —</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} (stok: {{ $p->stok }})</option>
                                @endforeach
                            </select>
                            @error('produk') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="jumlah" class="block text-sm font-medium text-stone-700 mb-1.5">Jumlah</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" x-model.number="jumlah" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm
                                          focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                            @error('jumlah') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            <p x-show="melebihiStok" x-cloak class="mt-1.5 text-xs text-red-600">Jumlah melebihi stok tersedia.</p>
                        </div>

                        {{-- Ringkasan subtotal live --}}
                        <div class="rounded-xl bg-stone-50 border border-stone-100 p-4" x-show="produkTerpilih" x-cloak>
                            <div class="flex justify-between text-xs text-stone-500">
                                <span>Harga satuan</span>
                                <span x-text="produkTerpilih ? 'Rp' + produkTerpilih.harga.toLocaleString('id-ID') : '-'"></span>
                            </div>
                            <div class="flex justify-between text-sm font-semibold text-ink mt-2 pt-2 border-t border-stone-200">
                                <span>Subtotal</span>
                                <span x-text="'Rp' + subtotal.toLocaleString('id-ID')"></span>
                            </div>
                        </div>

                        <button type="submit" :disabled="melebihiStok"
                                :class="melebihiStok ? 'opacity-50 cursor-not-allowed' : 'hover:bg-terracotta-700 active:scale-[0.99]'"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold transition shadow-sm shadow-terracotta-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.876-4.797 2.182-7.43.075-.64-.42-1.198-1.066-1.198H5.378M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                            Proses Transaksi
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Riwayat transaksi --}}
        <div class="lg:col-span-3">
            <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-100">
                    <h3 class="font-semibold text-sm text-ink">Riwayat Transaksi</h3>
                </div>

                @if ($riwayat->isEmpty())
                    <div class="px-5 py-14 text-center">
                        <p class="text-sm text-stone-400">Belum ada transaksi tercatat.</p>
                    </div>
                @else
                    <ul class="divide-y divide-stone-100">
                        @foreach ($riwayat as $t)
                            <li class="px-5 py-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-ink">Transaksi #{{ $t->id_transaksi }}</p>
                                        <p class="text-xs text-stone-400 mt-0.5">{{ $t->tanggal->translatedFormat('d M Y, H:i') }} &middot; oleh {{ $t->user->name ?? '—' }}</p>
                                    </div>
                                    <p class="text-sm font-bold text-ink tabular-nums">Rp{{ number_format($t->total, 0, ',', '.') }}</p>
                                </div>
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    @foreach ($t->detail as $d)
                                        <span class="inline-flex items-center text-xs px-2.5 py-1 rounded-full bg-stone-100 text-stone-600">
                                            {{ $d->produk->nama_produk ?? 'Produk dihapus' }} &times;{{ $d->jumlah }}
                                        </span>
                                    @endforeach
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="px-5 py-4 border-t border-stone-100">
                        {{ $riwayat->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
