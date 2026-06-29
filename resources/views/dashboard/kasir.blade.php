@extends('layouts.app')

@section('title', 'Dashboard Kasir')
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

    {{-- ===== BANNER SELAMAT DATANG (hijau untuk kasir) ===== --}}
    <div class="relative bg-gradient-to-br from-leaf-600 to-leaf-700 rounded-3xl p-6 sm:p-8 overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 rounded-full bg-white/5 -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-1/2 w-48 h-48 rounded-full bg-white/5 translate-y-1/2"></div>
        <div class="absolute top-4 right-32 w-24 h-24 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-2xl">🛒</span>
                    <span class="text-white/70 text-sm font-medium">Selamat bertugas</span>
                </div>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-white leading-tight">
                    {{ explode(' ', auth()->user()->name ?? 'Kasir')[0] }}!
                </h2>
                <p class="text-white/60 text-sm mt-2">
                    {{ now()->translatedFormat('l, d F Y') }}
                    &middot; Shift hari ini dimulai — semangat! 💪
                </p>
            </div>

            {{-- Ringkasan cepat hari ini --}}
            <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-2xl px-5 py-4 border border-white/20 shrink-0">
                <div class="text-center">
                    <p class="text-white/60 text-xs font-medium">Transaksi Saya</p>
                    <p class="font-display text-2xl font-semibold text-white mt-0.5">{{ $transaksiHariIni }}</p>
                    <p class="text-white/50 text-[10px]">hari ini</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-white/60 text-xs font-medium">Omzet Saya</p>
                    <p class="font-display text-2xl font-semibold text-white mt-0.5 tabular-nums">
                        Rp{{ number_format($omzetHariIni / 1000, 0, ',', '.') }}rb
                    </p>
                    <p class="text-white/50 text-[10px]">hari ini</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== KARTU STATISTIK KASIR ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Omzet Hari Ini --}}
        <div class="stat-card bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl bg-leaf-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-leaf-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-leaf-600 bg-leaf-50 px-2 py-1 rounded-full">Hari ini</span>
            </div>
            <p class="text-xs text-stone-500 font-medium">Omzet Saya Hari Ini</p>
            <p class="font-display text-2xl font-semibold text-ink mt-1 tabular-nums">
                Rp{{ number_format($omzetHariIni, 0, ',', '.') }}
            </p>
            <div class="mt-3 pt-3 border-t border-stone-100 text-xs text-stone-400">
                dari {{ $transaksiHariIni }} transaksi hari ini
            </div>
        </div>

        {{-- Omzet Bulan Ini --}}
        <div class="stat-card bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                    {{ now()->translatedFormat('M Y') }}
                </span>
            </div>
            <p class="text-xs text-stone-500 font-medium">Omzet Bulan Ini</p>
            <p class="font-display text-2xl font-semibold text-ink mt-1 tabular-nums">
                Rp{{ number_format($omzetBulanIni, 0, ',', '.') }}
            </p>
            <div class="mt-3 pt-3 border-t border-stone-100 text-xs text-stone-400">
                {{ $transaksiMingguIni }} transaksi minggu ini
            </div>
        </div>

        {{-- Total Semua Transaksi --}}
        <div class="stat-card bg-white rounded-2xl p-5 border border-stone-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium text-blue-500 bg-blue-50 px-2 py-1 rounded-full">Total</span>
            </div>
            <p class="text-xs text-stone-500 font-medium">Semua Transaksi Saya</p>
            <p class="font-display text-2xl font-semibold text-ink mt-1 tabular-nums">
                {{ number_format($totalTransaksiSaya) }}
            </p>
            <div class="mt-3 pt-3 border-t border-stone-100 text-xs text-stone-400">
                sejak bergabung
            </div>
        </div>

        {{-- Info Stok Produk --}}
        <div class="stat-card rounded-2xl p-5 border shadow-sm
            {{ $produkHabis > 0 ? 'bg-red-50 border-red-100' : 'bg-white border-stone-100' }}">
            <div class="flex items-start justify-between mb-4">
                <div class="w-11 h-11 rounded-2xl {{ $produkHabis > 0 ? 'bg-red-100' : 'bg-purple-50' }} flex items-center justify-center">
                    <svg class="w-5 h-5 {{ $produkHabis > 0 ? 'text-red-500' : 'text-purple-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375C2.754 3.75 2.25 4.254 2.25 4.875v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                </div>
                <span class="text-xs font-medium px-2 py-1 rounded-full
                    {{ $produkHabis > 0 ? 'text-red-600 bg-red-100' : 'text-purple-600 bg-purple-50' }}">
                    {{ $produkHabis > 0 ? 'Ada yg habis' : 'Stok aman' }}
                </span>
            </div>
            <p class="text-xs font-medium {{ $produkHabis > 0 ? 'text-red-500' : 'text-stone-500' }}">Produk Tersedia</p>
            <p class="font-display text-2xl font-semibold mt-1 {{ $produkHabis > 0 ? 'text-red-600' : 'text-ink' }}">
                {{ $produkTersedia }}
            </p>
            <div class="mt-3 pt-3 border-t {{ $produkHabis > 0 ? 'border-red-100 text-red-400' : 'border-stone-100 text-stone-400' }} text-xs">
                {{ $produkHabis }} produk stok habis
            </div>
        </div>
    </div>

    {{-- ===== GRAFIK + TRANSAKSI TERBARU ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik Omzet Kasir 6 Bulan --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-semibold text-ink">Performa Saya</h3>
                    <p class="text-xs text-stone-400 mt-0.5">Omzet saya 6 bulan terakhir</p>
                </div>
                <a href="{{ route('laporan.index') }}"
                   class="text-xs font-medium text-leaf-600 hover:text-leaf-700 bg-leaf-50 px-3 py-1.5 rounded-full transition">
                    Lihat laporan →
                </a>
            </div>

            @php $maxOmzet = $grafikBulanan->max('omzet') ?: 1; @endphp

            <div class="flex items-end gap-2 h-48">
                @foreach ($grafikBulanan as $i => $item)
                    @php
                        $pct = ($item['omzet'] / $maxOmzet) * 100;
                        $isCurrentMonth = $i === 5;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                        <span class="text-[10px] text-stone-400 tabular-nums">
                            {{ $item['omzet'] > 0 ? 'Rp'.number_format($item['omzet']/1000, 0, ',', '.').'rb' : '' }}
                        </span>
                        <div class="w-full rounded-t-xl relative group cursor-default"
                             style="height: {{ max($pct, 4) }}%; background: {{ $isCurrentMonth ? '#15803D' : '#D1FAE5' }}">
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-ink text-white text-[10px] font-medium px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-10">
                                Rp{{ number_format($item['omzet'], 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="text-[11px] font-medium {{ $isCurrentMonth ? 'text-leaf-600' : 'text-stone-400' }}">
                            {{ $item['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center gap-4 mt-4 pt-4 border-t border-stone-100">
                <div class="flex items-center gap-1.5">
                    <div class="w-3 h-3 rounded bg-leaf-600"></div>
                    <span class="text-xs text-stone-500">Bulan ini</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <div class="w-3 h-3 rounded bg-leaf-100"></div>
                    <span class="text-xs text-stone-500">Bulan lalu</span>
                </div>
            </div>
        </div>

        {{-- Transaksi Terbaru Kasir --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-ink">Transaksi Terbaru</h3>
                    <p class="text-xs text-stone-400 mt-0.5">5 terakhir milik Anda</p>
                </div>
                <span class="text-xl">🧾</span>
            </div>

            @if ($transaksiTerbaru->isEmpty())
                <div class="px-5 py-12 text-center">
                    <div class="text-4xl mb-3">🛒</div>
                    <p class="text-sm text-stone-400 font-medium">Belum ada transaksi</p>
                    <p class="text-xs text-stone-400 mt-1">Mulai catat penjualan pertama Anda</p>
                    <a href="{{ route('transaksi.index') }}"
                       class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-xl bg-leaf-600 text-white text-sm font-medium hover:bg-leaf-700 transition">
                        Catat Sekarang
                    </a>
                </div>
            @else
                <ul class="divide-y divide-stone-50">
                    @foreach ($transaksiTerbaru as $t)
                        <li class="px-4 py-3.5">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-semibold text-ink">
                                    #{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-ink tabular-nums">
                                        Rp{{ number_format($t->total, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('struk.show', $t) }}" target="_blank"
                                       class="text-[10px] text-leaf-600 bg-leaf-50 px-2 py-0.5 rounded-lg hover:bg-leaf-100 transition">
                                        🖨️
                                    </a>
                                </div>
                            </div>
                            <p class="text-[10px] text-stone-400">{{ $t->tanggal->translatedFormat('d M Y, H:i') }}</p>
                            <div class="mt-1.5 flex flex-wrap gap-1">
                                @foreach ($t->detail as $d)
                                    <span class="text-[10px] bg-stone-100 text-stone-600 px-2 py-0.5 rounded-full">
                                        {{ $d->produk->nama_produk ?? '?' }} ×{{ $d->jumlah }}
                                    </span>
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="px-5 py-3 border-t border-stone-100 text-center">
                    <a href="{{ route('transaksi.index') }}"
                       class="text-xs font-medium text-leaf-600 hover:text-leaf-700">
                        Lihat semua riwayat →
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- ===== AKSI CEPAT KASIR ===== --}}
    <div>
        <h3 class="font-semibold text-ink mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <a href="{{ route('transaksi.index') }}"
               class="quick-card group bg-gradient-to-br from-leaf-600 to-leaf-700 rounded-2xl p-5 shadow-sm shadow-leaf-600/20">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.876-4.797 2.182-7.43.075-.64-.42-1.198-1.066-1.198H5.378M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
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
                <p class="text-sm font-semibold text-white">Laporan Saya</p>
                <p class="text-xs text-white/60 mt-0.5">Riwayat & statistik</p>
            </a>

            <a href="{{ route('produk.index') }}"
               class="quick-card group bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-5 shadow-sm shadow-purple-500/20">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375C2.754 3.75 2.25 4.254 2.25 4.875v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">Daftar Produk</p>
                <p class="text-xs text-white/60 mt-0.5">Cek harga & stok</p>
            </a>

            <a href="{{ route('profil.edit') }}"
               class="quick-card group bg-gradient-to-br from-stone-600 to-stone-700 rounded-2xl p-5 shadow-sm shadow-stone-600/20">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-3 group-hover:bg-white/30 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">Profil Saya</p>
                <p class="text-xs text-white/60 mt-0.5">Ubah data akun</p>
            </a>
        </div>
    </div>

</div>
@endsection
