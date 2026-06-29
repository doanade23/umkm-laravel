@extends('layouts.app')

@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-semibold text-ink">
                {{ auth()->user()->isAdmin() ? 'Kelola Produk' : 'Daftar Produk' }}
            </h2>
            <p class="text-sm text-stone-500 mt-1">
                {{ auth()->user()->isAdmin() ? 'Kelola daftar produk, harga, dan stok toko Anda.' : 'Lihat daftar produk dan informasi stok.' }}
            </p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('produk.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Produk
            </a>
        @endif
    </div>

    {{-- Search --}}
    <form method="GET" class="relative max-w-sm">
        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk..."
               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
    </form>

    {{-- Tabel --}}
    <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left font-medium text-stone-500 px-5 py-3">Nama Produk</th>
                        <th class="text-right font-medium text-stone-500 px-5 py-3">Harga</th>
                        <th class="text-center font-medium text-stone-500 px-5 py-3">Stok</th>
                        <th class="text-center font-medium text-stone-500 px-5 py-3">Status</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-right font-medium text-stone-500 px-5 py-3">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($produk as $p)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="px-5 py-3.5 font-medium text-ink">{{ $p->nama_produk }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums text-stone-700">Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-center tabular-nums text-stone-700">{{ $p->stok }}</td>
                            <td class="px-5 py-3.5 text-center">
                                @if ($p->status_stok === 'habis')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600">Habis</span>
                                @elseif ($p->status_stok === 'menipis')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-600">Menipis</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-leaf-500/10 text-leaf-600">Tersedia</span>
                                @endif
                            </td>
                            @if (auth()->user()->isAdmin())
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('produk.edit', $p) }}"
                                           class="p-2 rounded-lg text-stone-500 hover:bg-stone-100 hover:text-ink transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('produk.destroy', $p) }}"
                                              onsubmit="return confirm('Hapus produk &quot;{{ $p->nama_produk }}&quot;? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg text-stone-500 hover:bg-red-50 hover:text-red-600 transition" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="px-5 py-14 text-center">
                                <p class="text-sm text-stone-400">
                                    @if (request('cari'))
                                        Tidak ada produk yang cocok dengan "{{ request('cari') }}".
                                    @else
                                        Belum ada produk terdaftar.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($produk->hasPages())
        <div class="flex justify-center">
            {{ $produk->links() }}
        </div>
    @endif
</div>
@endsection

