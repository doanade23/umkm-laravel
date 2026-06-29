{{-- Notifikasi stok — hanya tampil jika ada stok yang perlu perhatian --}}
@php
    $stokBermasalah = \App\Models\Produk::where('stok', '<=', 5)->count();
@endphp

@if ($stokBermasalah > 0)
    <a href="{{ route('produk.index') }}"
       class="mx-3 mb-2 flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-red-50 border border-red-100 hover:bg-red-100 transition">
        <div class="w-7 h-7 rounded-lg bg-red-100 flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-red-700">{{ $stokBermasalah }} produk stok menipis</p>
            <p class="text-[10px] text-red-500">Klik untuk cek →</p>
        </div>
    </a>
@endif
