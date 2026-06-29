@props(['kasir' => null])

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Nama Lengkap</label>
        <input type="text" id="name" name="name" required
               value="{{ old('name', $kasir->name ?? '') }}"
               placeholder="contoh: Budi Santoso"
               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
        @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-stone-700 mb-1.5">Username</label>
        <input type="text" id="username" name="username" required
               value="{{ old('username', $kasir->username ?? '') }}"
               placeholder="contoh: kasir1"
               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
        @error('username') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-stone-700 mb-1.5">
            Password
            @if ($kasir) <span class="text-stone-400 font-normal">(kosongkan jika tidak diubah)</span> @endif
        </label>
        <input type="password" id="password" name="password"
               {{ $kasir ? '' : 'required' }}
               placeholder="{{ $kasir ? '••••••' : 'Min. 6 karakter' }}"
               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
        @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
