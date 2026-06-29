@props(['produk' => null])

<div class="space-y-5">
    <div>
        <label for="nama_produk" class="block text-sm font-medium text-stone-700 mb-1.5">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" required
               value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
               placeholder="contoh: Kopi Robusta 250gr"
               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
        @error('nama_produk') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="harga" class="block text-sm font-medium text-stone-700 mb-1.5">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" step="1" required
                   value="{{ old('harga', $produk->harga ?? '') }}"
                   placeholder="0"
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                          focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
            @error('harga') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="stok" class="block text-sm font-medium text-stone-700 mb-1.5">Stok</label>
            <input type="number" id="stok" name="stok" min="0" step="1" required
                   value="{{ old('stok', $produk->stok ?? '') }}"
                   placeholder="0"
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                          focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
            @error('stok') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
