@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .stat-card { transition: transform 0.15s ease, box-shadow 0.15s ease; }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px -4px rgba(0,0,0,0.08); }
    .quick-card { transition: transform 0.15s ease, box-shadow 0.15s ease; }
    .quick-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px -4px rgba(0,0,0,0.08); }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    {{-- ===== HEADER SELAMAT DATANG ===== --}}
    <div class="relative bg-gradient-to-br from-terracotta-600 to-terracotta-700 rounded-3xl p-6 sm:p-8 overflow-hidden">
        {{-- Dekorasi latar --}}
        <div class="absolute top-0 right-0 w-64 h-64 rounded-full bg-white/5 -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-1/2 w-48 h-48 rounded-full bg-white/5 translate-y-1/2"></div>
        <div class="absolute top-4 right-32 w-24 h-24 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-2xl">👋</span>
                    <span class="text-white/70 text-sm font-medium">Selamat datang kembali</span>
                </div>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-white leading-tight">
                    {{ explode(' ', auth()->user()->name ?? 'Admin')[0] }}!
                </h2>
                <p class="text-white/60 text-sm mt-2">
                    {{ now()->translatedFormat('l, d F Y') }} &middot;
                    <span class="text-white/80 font-medium">{{ ucfirst(auth()->user()->role) }}</span>
                </p>
            </div>

            {{-- Ringkasan cepat di header --}}
            <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-2xl px-5 py-4 border border-white/20 shrink-0">
                <div class="text-center">
                    <p class="text-white/60 text-xs font-medium">Transaksi Hari Ini</p>
                    <p class="font-display text-2xl font-semibold text-white mt-0.5">{{ $totalTransaksiHariIni }}</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-white/60 text-xs font-medium">Omzet Hari Ini</p>
                    <p class="font-display text-2xl font-semibold text-white mt-0.5 tabular-nums">
                        Rp{{ number_format($omzetHariIni / 1000, 0, ',', '.') }}rb
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Omzet Bulan Ini --}}
        <div class="stat-card bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-leaf-600 bg-leaf-50 px-2 py-1 rounded-full">
                    {{ now()->translatedFormat('M Y') }}
                </span>
            </div>
            <p class="text-xs text-stone-500 font-medium">Omzet Bulan Ini</p>
            <p class="font-display text-2xl font-semibold text-ink mt-1 tabular-nums">
                Rp{{ number_format($omzetBulanIni, 0, ',', '.') }}
            </p>
            <div class="mt-3 pt-3 border-t border-stone-100 flex items-center gap-1.5">
                <div class="w-1.5 h-1.5 rounded-full bg-leaf-500"></div>
                <p class="text-xs text-stone-400">Terus diperbarui real-time</p>
            </div>
        </div>

        {{-- Total Transaksi Bulan Ini --}}
        <div class="stat-card bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">
                    Bulan ini
                </span>
            </div>
            <p class="text-xs text-stone-500 font-medium">Total Transaksi</p>
            <p class="font-display text-2xl font-semibold text-ink mt-1 tabular-nums">
                {{ number_format($totalTransaksiHariIni) }}
                <span class="text-sm font-sans font-normal text-stone-400">hari ini</span>
            </p>
            <div class="mt-3 pt-3 border-t border-stone-100 flex items-center gap-1.5">
                <div class="w-1.5 h-1.5 rounded-full bg-blue-400"></div>
                <p class="text-xs text-stone-400">Semua kasir tergabung</p>
            </div>
        </div>

        {{-- Total Produk --}}
        <div class="stat-card bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl bg-purple-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-full">
                    Produk
                </span>
            </div>
            <p class="text-xs text-stone-500 font-medium">Total Produk</p>
            <p class="font-display text-2xl font-semibold text-ink mt-1">{{ $totalProduk }}</p>
            <div class="mt-3 pt-3 border-t border-stone-100 flex items-center gap-1.5">
                <div class="w-1.5 h-1.5 rounded-full bg-purple-400"></div>
                <p class="text-xs text-stone-400">Jenis produk terdaftar</p>
            </div>
        </div>

        {{-- Perlu Perhatian --}}
        <div class="stat-card rounded-2xl p-5 border shadow-sm
            {{ ($stokMenipis + $stokHabis) > 0 ? 'bg-red-50 border-red-100' : 'bg-white border-stone-100' }}">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl {{ ($stokMenipis + $stokHabis) > 0 ? 'bg-red-100' : 'bg-leaf-50' }} flex items-center justify-center">
                    @if(($stokMenipis + $stokHabis) > 0)
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                    @else
                        <svg class="w-5 h-5 text-leaf-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                        </svg>
                    @endif
                </div>
                <span class="text-xs font-medium px-2 py-1 rounded-full
                    {{ ($stokMenipis + $stokHabis) > 0 ? 'text-red-600 bg-red-100' : 'text-leaf-600 bg-leaf-50' }}">
                    {{ ($stokMenipis + $stokHabis) > 0 ? 'Perhatian' : 'Aman' }}
                </span>
            </div>
            <p class="text-xs font-medium {{ ($stokMenipis + $stokHabis) > 0 ? 'text-red-600' : 'text-stone-500' }}">Stok Produk</p>
            <p class="font-display text-2xl font-semibold mt-1 {{ ($stokMenipis + $stokHabis) > 0 ? 'text-red-600' : 'text-ink' }}">
                {{ $stokMenipis + $stokHabis }}
            </p>
            <div class="mt-3 pt-3 border-t {{ ($stokMenipis + $stokHabis) > 0 ? 'border-red-100' : 'border-stone-100' }} text-xs {{ ($stokMenipis + $stokHabis) > 0 ? 'text-red-400' : 'text-stone-400' }}">
                {{ $stokMenipis }} menipis &middot; {{ $stokHabis }} habis
            </div>
        </div>
    </div>

    {{-- ===== GRAFIK + TRANSAKSI TERBARU ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik Omzet 6 Bulan --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-100 shadow-sm p-6"
             x-data="{
                bulan: @json($transaksiTerbaru->isNotEmpty() ? collect(range(5,0))->map(fn($i) => now()->subMonths($i)->translatedFormat('M')) : []),
             }">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-semibold text-ink">Tren Penjualan</h3>
                    <p class="text-xs text-stone-400 mt-0.5">6 bulan terakhir</p>
                </div>
                <a href="{{ route('laporan.index') }}"
                   class="text-xs font-medium text-terracotta-600 hover:text-terracotta-700 bg-terracotta-50 px-3 py-1.5 rounded-full transition">
                    Lihat laporan →
                </a>
            </div>

            {{-- Grafik batang sederhana via Alpine --}}
            @php
                $grafikData = collect(range(5, 0))->map(function($i) {
                    $bulan = now()->subMonths($i);
                    return [
                        'label' => $bulan->translatedFormat('M'),
                        'omzet' => (float) \App\Models\Transaksi::whereYear('tanggal', $bulan->year)
                            ->whereMonth('tanggal', $bulan->month)->sum('total'),
                    ];
                });
                $maxOmzet = $grafikData->max('omzet') ?: 1;
            @endphp

            <div class="flex items-end gap-2 h-48">
                @foreach ($grafikData as $i => $item)
                    @php
                        $pct = ($item['omzet'] / $maxOmzet) * 100;
                        $isCurrentMonth = $i === 5;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                        <span class="text-[10px] text-stone-400 tabular-nums">
                            {{ $item['omzet'] > 0 ? 'Rp'.number_format($item['omzet']/1000, 0, ',', '.').'rb' : '' }}
                        </span>
                        <div class="w-full rounded-t-xl relative group cursor-default"
                             style="height: {{ max($pct, 4) }}%; background: {{ $isCurrentMonth ? '#B45309' : '#E7E5E4' }}">
                            {{-- Tooltip --}}
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-ink text-white text-[10px] font-medium px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-10">
                                Rp{{ number_format($item['omzet'], 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="text-[11px] font-medium {{ $isCurrentMonth ? 'text-terracotta-600' : 'text-stone-400' }}">
                            {{ $item['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center gap-4 mt-4 pt-4 border-t border-stone-100">
                <div class="flex items-center gap-1.5">
                    <div class="w-3 h-3 rounded bg-terracotta-600"></div>
                    <span class="text-xs text-stone-500">Bulan ini</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <div class="w-3 h-3 rounded bg-stone-200"></div>
                    <span class="text-xs text-stone-500">Bulan lalu</span>
                </div>
            </div>
        </div>

        {{-- Produk Terlaris --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-ink">Produk Terlaris</h3>
                    <p class="text-xs text-stone-400 mt-0.5">Berdasarkan total terjual</p>
                </div>
                <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center">
                    🏆
                </div>
            </div>

            @if ($produkTerlaris->isEmpty() || $produkTerlaris->every(fn($p) => !$p->total_terjual))
                <div class="px-5 py-12 text-center">
                    <div class="text-4xl mb-3">📦</div>
                    <p class="text-sm text-stone-400">Belum ada data penjualan.</p>
                </div>
            @else
                <ul class="divide-y divide-stone-50 px-2 py-2">
                    @foreach ($produkTerlaris->where('total_terjual', '>', 0)->take(5) as $index => $p)
                        <li class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-stone-50 transition">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0
                                {{ $index === 0 ? 'bg-amber-100 text-amber-600' : ($index === 1 ? 'bg-stone-100 text-stone-600' : ($index === 2 ? 'bg-orange-100 text-orange-600' : 'bg-stone-50 text-stone-400')) }}">
                                {{ $index + 1 }}
                            </span>
                            <p class="text-sm font-medium text-ink truncate flex-1">{{ $p->nama_produk }}</p>
                            <span class="text-xs font-semibold text-leaf-600 bg-leaf-50 px-2 py-0.5 rounded-full shrink-0">
                                {{ $p->total_terjual }}x
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- ===== TRANSAKSI TERBARU ===== --}}
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-ink">Transaksi Terbaru</h3>
                <p class="text-xs text-stone-400 mt-0.5">5 transaksi terakhir</p>
            </div>
            <a href="{{ route('transaksi.index') }}"
               class="text-xs font-medium text-terracotta-600 hover:text-terracotta-700 bg-terracotta-50 px-3 py-1.5 rounded-full transition">
                Lihat semua →
            </a>
        </div>

        @if ($transaksiTerbaru->isEmpty())
            <div class="px-5 py-14 text-center">
                <div class="text-5xl mb-4">🧾</div>
                <p class="text-sm font-medium text-stone-500">Belum ada transaksi hari ini</p>
                <p class="text-xs text-stone-400 mt-1">Transaksi baru akan muncul di sini</p>
                <a href="{{ route('transaksi.index') }}"
                   class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-xl bg-terracotta-600 text-white text-sm font-medium hover:bg-terracotta-700 transition">
                    Catat Transaksi Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-stone-50/60">
                            <th class="text-left font-medium text-stone-400 text-xs px-5 py-3">No. Transaksi</th>
                            <th class="text-left font-medium text-stone-400 text-xs px-5 py-3">Waktu</th>
                            <th class="text-left font-medium text-stone-400 text-xs px-5 py-3">Kasir</th>
                            <th class="text-right font-medium text-stone-400 text-xs px-5 py-3">Total</th>
                            <th class="text-center font-medium text-stone-400 text-xs px-5 py-3">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-50">
                        @foreach ($transaksiTerbaru as $t)
                            <tr class="hover:bg-stone-50/60 transition">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-xl bg-terracotta-50 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 text-terracotta-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M3.75 4.5h16.5a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z"/>
                                            </svg>
                                        </div>
                                        <span class="font-semibold text-ink">#{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-stone-500 text-xs">{{ $t->tanggal->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-leaf-100 text-leaf-700 text-[10px] font-bold flex items-center justify-center">
                                            {{ strtoupper(substr($t->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="text-stone-600 text-xs">{{ $t->user->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="font-bold text-ink tabular-nums">Rp{{ number_format($t->total, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <a href="{{ route('struk.show', $t) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-xs font-medium text-terracotta-600 hover:text-terracotta-700 bg-terracotta-50 hover:bg-terracotta-100 px-2.5 py-1 rounded-lg transition">
                                        🖨️ Cetak
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ===== AKSI CEPAT ===== --}}
    <div>
        <h3 class="font-semibold text-ink mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 {{ auth()->user()->isAdmin() ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} gap-4">

            <a href="{{ route('transaksi.index') }}"
               class="quick-card group bg-gradient-to-br from-leaf-600 to-leaf-700 rounded-2xl p-5 shadow-sm shadow-leaf-600/20">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">Catat Transaksi</p>
                <p class="text-xs text-white/60 mt-0.5">Input penjualan baru</p>
            </a>

            <a href="{{ route('laporan.index') }}"
               class="quick-card group bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 shadow-sm shadow-blue-500/20">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">Lihat Laporan</p>
                <p class="text-xs text-white/60 mt-0.5">Ringkasan penjualan</p>
            </a>

            <a href="{{ route('produk.index') }}"
               class="quick-card group bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-5 shadow-sm shadow-purple-500/20">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375C2.754 3.75 2.25 4.254 2.25 4.875v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">{{ auth()->user()->isAdmin() ? 'Kelola Produk' : 'Daftar Produk' }}</p>
                <p class="text-xs text-white/60 mt-0.5">{{ auth()->user()->isAdmin() ? 'Tambah & edit produk' : 'Lihat stok produk' }}</p>
            </a>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('kasir.index') }}"
                   class="quick-card group bg-gradient-to-br from-terracotta-600 to-terracotta-700 rounded-2xl p-5 shadow-sm shadow-terracotta-600/20">
                    <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-white">Kelola Kasir</p>
                    <p class="text-xs text-white/60 mt-0.5">Manajemen akun kasir</p>
                </a>
            @endif
        </div>
    </div>

</div>
@endsection


@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="font-display text-2xl font-semibold text-ink">Halo, {{ explode(' ', auth()->user()->name ?? 'Admin')[0] }} 👋</h2>
        <p class="text-sm text-stone-500 mt-1">Berikut ringkasan toko Anda hari ini, {{ now()->translatedFormat('d F Y') }}.</p>
    </div>

    {{-- Kartu statistik utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-ink text-paper rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full bg-terracotta-600/30 blur-2xl"></div>
            <p class="text-xs text-stone-400 font-medium">Omzet Hari Ini</p>
            <p class="font-display text-3xl font-semibold mt-2 tabular-nums">Rp{{ number_format($omzetHariIni, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-400 mt-3">{{ $totalTransaksiHariIni }} transaksi tercatat</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500 font-medium">Omzet Bulan Ini</p>
            <p class="font-display text-3xl font-semibold mt-2 text-ink tabular-nums">Rp{{ number_format($omzetBulanIni, 0, ',', '.') }}</p>
            <p class="text-xs text-leaf-600 mt-3 flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 10.5 7.5-7.5 7.5 7.5M12 3v18"/></svg>
                {{ now()->translatedFormat('F Y') }}
            </p>
        </div>

        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500 font-medium">Total Produk</p>
            <p class="font-display text-3xl font-semibold mt-2 text-ink tabular-nums">{{ $totalProduk }}</p>
            <p class="text-xs text-stone-400 mt-3">jenis produk terdaftar</p>
        </div>

        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500 font-medium">Perlu Perhatian</p>
            <p class="font-display text-3xl font-semibold mt-2 text-terracotta-600 tabular-nums">{{ $stokMenipis + $stokHabis }}</p>
            <p class="text-xs text-stone-400 mt-3">{{ $stokMenipis }} stok menipis &middot; {{ $stokHabis }} habis</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Transaksi terbaru (gaya nota) --}}
        <div class="lg:col-span-3 bg-white border border-stone-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                <h3 class="font-semibold text-sm text-ink">Transaksi Terbaru</h3>
                <a href="{{ route('transaksi.index') }}" class="text-xs font-medium text-terracotta-600 hover:text-terracotta-700">Lihat semua →</a>
            </div>

            @if ($transaksiTerbaru->isEmpty())
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-stone-400">Belum ada transaksi.</p>
                </div>
            @else
                <ul class="divide-y divide-stone-100">
                    @foreach ($transaksiTerbaru as $t)
                        <li class="px-5 py-3.5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-terracotta-50 flex items-center justify-center text-terracotta-600 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M3.75 4.5h16.5a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-ink">Transaksi #{{ $t->id_transaksi }}</p>
                                    <p class="text-xs text-stone-400">{{ $t->tanggal->translatedFormat('d M Y, H:i') }}</p>
                                </div>
                            </div>
                            <p class="text-sm font-semibold text-ink tabular-nums">Rp{{ number_format($t->total, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Produk terlaris --}}
        <div class="lg:col-span-2 bg-white border border-stone-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-100">
                <h3 class="font-semibold text-sm text-ink">Produk Terlaris</h3>
            </div>

            @if ($produkTerlaris->isEmpty() || $produkTerlaris->every(fn($p) => !$p->total_terjual))
                <div class="px-5 py-10 text-center">
                    <p class="text-sm text-stone-400">Belum ada data penjualan.</p>
                </div>
            @else
                <ul class="divide-y divide-stone-100">
                    @foreach ($produkTerlaris as $p)
                        @if ($p->total_terjual)
                            <li class="px-5 py-3.5 flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-ink truncate">{{ $p->nama_produk }}</p>
                                <span class="text-xs font-semibold text-leaf-600 bg-leaf-500/10 px-2 py-1 rounded-full shrink-0">{{ $p->total_terjual }} terjual</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Aksi cepat --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @if (auth()->user()->isAdmin())
            <a href="{{ route('produk.create') }}" class="group bg-white border border-stone-200 rounded-2xl p-5 hover:border-terracotta-600/40 hover:shadow-sm transition flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-terracotta-50 flex items-center justify-center text-terracotta-600 group-hover:bg-terracotta-600 group-hover:text-white transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">Tambah Produk</p>
                    <p class="text-xs text-stone-400">Daftarkan produk baru</p>
                </div>
            </a>
        @endif

        <a href="{{ route('transaksi.index') }}" class="group bg-white border border-stone-200 rounded-2xl p-5 hover:border-leaf-600/40 hover:shadow-sm transition flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-leaf-500/10 flex items-center justify-center text-leaf-600 group-hover:bg-leaf-600 group-hover:text-white transition shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M3.75 4.5h16.5a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-ink">Catat Transaksi</p>
                <p class="text-xs text-stone-400">Input penjualan baru</p>
            </div>
        </a>

        <a href="{{ route('produk.index') }}" class="group bg-white border border-stone-200 rounded-2xl p-5 hover:border-stone-400 hover:shadow-sm transition flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-stone-100 flex items-center justify-center text-stone-600 group-hover:bg-stone-700 group-hover:text-white transition shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5M3.75 6h16.5M3.75 18h16.5"/></svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-ink">{{ auth()->user()->isAdmin() ? 'Kelola Produk' : 'Lihat Produk' }}</p>
                <p class="text-xs text-stone-400">Lihat seluruh daftar</p>
            </div>
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('kasir.index') }}" class="group bg-white border border-stone-200 rounded-2xl p-5 hover:border-stone-400 hover:shadow-sm transition flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-stone-100 flex items-center justify-center text-stone-600 group-hover:bg-stone-700 group-hover:text-white transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">Kelola Kasir</p>
                    <p class="text-xs text-stone-400">Manajemen akun kasir</p>
                </div>
            </a>
        @endif
    </div>
</div>
@endsection
