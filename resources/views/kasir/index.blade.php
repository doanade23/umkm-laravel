@extends('layouts.app')

@section('title', 'Kelola Kasir')
@section('page-title', 'Kelola Kasir')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-semibold text-ink">Kelola Kasir</h2>
            <p class="text-sm text-stone-500 mt-1">Kelola akun kasir yang bisa mengakses sistem.</p>
        </div>
        <a href="{{ route('kasir.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold
                  hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Kasir
        </a>
    </div>

    {{-- Info ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500 font-medium">Total Kasir</p>
            <p class="font-display text-3xl font-semibold mt-2 text-ink">{{ $kasir->count() }}</p>
            <p class="text-xs text-stone-400 mt-2">akun aktif</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500 font-medium">Akun Admin</p>
            <p class="font-display text-3xl font-semibold mt-2 text-terracotta-600">1</p>
            <p class="text-xs text-stone-400 mt-2">tidak dapat dihapus</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500 font-medium">Login Aktif</p>
            <p class="font-display text-3xl font-semibold mt-2 text-leaf-600">{{ $kasir->count() + 1 }}</p>
            <p class="text-xs text-stone-400 mt-2">total pengguna sistem</p>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left font-medium text-stone-500 px-5 py-3">Nama</th>
                        <th class="text-left font-medium text-stone-500 px-5 py-3">Username</th>
                        <th class="text-center font-medium text-stone-500 px-5 py-3">Role</th>
                        <th class="text-left font-medium text-stone-500 px-5 py-3">Dibuat</th>
                        <th class="text-right font-medium text-stone-500 px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($kasir as $k)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-leaf-500/10 text-leaf-700 flex items-center justify-center text-xs font-semibold shrink-0">
                                        {{ strtoupper(substr($k->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-ink">{{ $k->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-stone-600 font-mono text-xs">{{ $k->username }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-leaf-500/10 text-leaf-700">
                                    Kasir
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-stone-500 text-xs">{{ $k->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('kasir.edit', $k) }}"
                                       class="p-2 rounded-lg text-stone-500 hover:bg-stone-100 hover:text-ink transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('kasir.destroy', $k) }}"
                                          onsubmit="return confirm('Hapus akun kasir &quot;{{ $k->name }}&quot;?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 rounded-lg text-stone-500 hover:bg-red-50 hover:text-red-600 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-12 h-12 rounded-full bg-stone-100 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                                    </div>
                                    <p class="text-sm text-stone-400">Belum ada akun kasir.</p>
                                    <a href="{{ route('kasir.create') }}"
                                       class="text-sm font-medium text-terracotta-600 hover:text-terracotta-700">
                                        Tambah kasir pertama →
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
