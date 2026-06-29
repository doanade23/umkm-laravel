@extends('layouts.app')

@section('title', 'Laporan Saya')
@section('page-title', 'Laporan Penjualan')

@push('styles')
<style>
    @media print {
        aside, header, footer, .no-print { display: none !important; }
        main { padding: 0 !important; }
    }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-semibold text-ink">Laporan Saya</h2>
            <p class="text-sm text-stone-500 mt-1">Ringkasan transaksi yang Anda catat.</p>
        </div>
        <button onclick="window.print()"
                class="no-print inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-600 hover:bg-stone-50 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/></svg>
            Cetak / PDF
        </button>
    </div>

    {{-- Filter tanggal --}}
    <form method="GET" class="no-print flex flex-wrap items-end gap-3 bg-white border border-stone-200 rounded-2xl p-4">
        <div>
            <label class="block text-xs font-medium text-stone-500 mb-1.5">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}"
                   class="px-3 py-2 rounded-xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-stone-500 mb-1.5">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}"
                   class="px-3 py-2 rounded-xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
        </div>
        <button type="submit"
                class="px-4 py-2 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 transition">
            Tampilkan
        </button>
    </form>

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-ink text-paper rounded-2xl p-5 relative overflow-hidden">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-terracotta-600/20 blur-2xl"></div>
            <p class="text-xs text-stone-400">Total Omzet Saya</p>
            <p class="font-display text-3xl font-semibold mt-2 tabular-nums">Rp{{ number_format($totalOmzetSaya, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-400 mt-2">{{ \Carbon\Carbon::parse($dari)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d M Y') }}</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500">Transaksi Saya</p>
            <p class="font-display text-3xl font-semibold mt-2 text-ink">{{ $totalTransaksiSaya }}</p>
            <p class="text-xs text-stone-400 mt-2">transaksi tercatat</p>
        </div>
        <div class="bg-white border border-stone-200 rounded-2xl p-5">
            <p class="text-xs text-stone-500">Rata-rata / Transaksi</p>
            <p class="font-display text-3xl font-semibold mt-2 text-ink tabular-nums">Rp{{ number_format($rataPerTransaksi, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-400 mt-2">nilai rata-rata</p>
        </div>
    </div>

    {{-- Grafik 6 bulan --}}
    <div class="bg-white border border-stone-200 rounded-2xl p-5"
         x-data="{
            data: {{ $grafikBulanan->toJson() }},
            get maxVal() { return Math.max(...this.data.map(d => d.omzet), 1) },
            pct(v) { return (v / this.maxVal * 100).toFixed(1) }
         }">
        <h3 class="font-semibold text-sm text-ink mb-5">Omzet Saya — 6 Bulan Terakhir</h3>
        <div class="flex items-end gap-2 h-36">
            <template x-for="(item, i) in data" :key="i">
                <div class="flex-1 flex flex-col items-center gap-1.5">
                    <span class="text-[10px] text-stone-500 tabular-nums"
                          x-text="item.omzet > 0 ? 'Rp' + (item.omzet/1000).toFixed(0) + 'rb' : ''"></span>
                    <div class="w-full rounded-t-lg transition-all duration-500 min-h-[4px]"
                         :class="i === data.length - 1 ? 'bg-terracotta-600' : 'bg-stone-200'"
                         :style="'height: ' + pct(item.omzet) + '%'"></div>
                    <span class="text-[10px] text-stone-400 text-center" x-text="item.label"></span>
                </div>
            </template>
        </div>
    </div>

    {{-- Tabel transaksi --}}
    <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100">
            <h3 class="font-semibold text-sm text-ink">Riwayat Transaksi Saya</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left font-medium text-stone-500 px-5 py-3">No.</th>
                        <th class="text-left font-medium text-stone-500 px-5 py-3">Tanggal</th>
                        <th class="text-left font-medium text-stone-500 px-5 py-3">Produk</th>
                        <th class="text-right font-medium text-stone-500 px-5 py-3">Total</th>
                        <th class="text-center font-medium text-stone-500 px-5 py-3 no-print">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($transaksi as $t)
                        <tr class="hover:bg-stone-50/50">
                            <td class="px-5 py-3 text-stone-500 tabular-nums">#{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-3 text-stone-600">{{ $t->tanggal->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-5 py-3 text-stone-600">
                                @foreach ($t->detail as $d)
                                    <span>{{ $d->produk->nama_produk ?? '?' }} ({{ $d->jumlah }})</span>@if (!$loop->last), @endif
                                @endforeach
                            </td>
                            <td class="px-5 py-3 text-right font-semibold text-ink tabular-nums">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-center no-print">
                                <a href="{{ route('struk.show', $t) }}" target="_blank"
                                   class="text-xs text-terracotta-600 hover:text-terracotta-700 font-medium">Cetak</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-stone-400">
                                Tidak ada transaksi dalam periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transaksi->hasPages())
            <div class="px-5 py-4 border-t border-stone-100 no-print">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
