<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $transaksi->id_transaksi }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#1C1917',
                        paper: '#FFFBF5',
                        terracotta: { 600:'#B45309', 700:'#92400E' },
                        stone: { 100:'#F5F5F4', 200:'#E7E5E4', 400:'#A8A29E', 500:'#78716C' },
                    },
                    fontFamily: {
                        display: ['Fraunces', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .struk-wrapper {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 80mm !important;
            }
        }
        @media screen {
            body { background: #F5F5F4; }
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased py-8">

    {{-- Toolbar (hanya muncul di layar, tidak di cetak) --}}
    <div class="no-print max-w-sm mx-auto mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('transaksi.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-stone-500 hover:text-ink transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Kembali
        </a>
        <button onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z"/></svg>
            Cetak Struk
        </button>
    </div>

    {{-- Struk --}}
    <div class="struk-wrapper max-w-sm mx-auto bg-white rounded-2xl shadow-lg border border-stone-200 overflow-hidden p-6">

        {{-- Header --}}
        <div class="text-center border-b border-dashed border-stone-200 pb-4 mb-4">
            <div class="w-10 h-10 rounded-xl bg-terracotta-600 flex items-center justify-center mx-auto mb-2">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5 12 3l9 6.5M5 9.5V20a1 1 0 0 0 1 1h3.5v-6h5v6H18a1 1 0 0 0 1-1V9.5"/></svg>
            </div>
            <p class="font-display font-semibold text-lg text-ink">Warung Digital</p>
            <p class="text-xs text-stone-500 mt-0.5">Bukti Pembelian</p>
        </div>

        {{-- Info transaksi --}}
        <div class="space-y-1.5 text-xs mb-4">
            <div class="flex justify-between">
                <span class="text-stone-500">No. Transaksi</span>
                <span class="font-semibold text-ink">#{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Tanggal</span>
                <span class="text-ink">{{ $transaksi->tanggal->translatedFormat('d M Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Jam</span>
                <span class="text-ink">{{ $transaksi->tanggal->format('H:i') }} WIB</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Kasir</span>
                <span class="text-ink">{{ $transaksi->user->name ?? '-' }}</span>
            </div>
        </div>

        {{-- Garis pembatas --}}
        <div class="border-t border-dashed border-stone-200 my-3"></div>

        {{-- Detail item --}}
        <div class="space-y-2.5 mb-3">
            @foreach ($transaksi->detail as $d)
                <div>
                    <p class="text-sm font-medium text-ink">{{ $d->produk->nama_produk ?? 'Produk dihapus' }}</p>
                    <div class="flex justify-between text-xs text-stone-500 mt-0.5">
                        <span>{{ $d->jumlah }} x Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                        <span class="font-medium text-ink">Rp{{ number_format($d->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Garis pembatas --}}
        <div class="border-t border-dashed border-stone-200 my-3"></div>

        {{-- Total --}}
        <div class="flex justify-between items-center">
            <span class="text-sm font-semibold text-ink">TOTAL</span>
            <span class="font-display text-xl font-semibold text-ink">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</span>
        </div>

        {{-- Footer --}}
        <div class="border-t border-dashed border-stone-200 mt-4 pt-4 text-center">
            <p class="text-xs text-stone-500">Terima kasih atas pembelian Anda!</p>
            <p class="text-xs text-stone-400 mt-1">Barang yang sudah dibeli tidak dapat dikembalikan.</p>
            <div class="flex items-center justify-center gap-1 mt-3">
                @for ($i = 0; $i < 20; $i++) <span class="w-1 h-1 rounded-full bg-stone-200"></span> @endfor
            </div>
        </div>
    </div>

    {{-- Tombol transaksi baru (hanya layar) --}}
    <div class="no-print max-w-sm mx-auto mt-4 text-center">
        <a href="{{ route('transaksi.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-600 hover:bg-stone-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Transaksi Baru
        </a>
    </div>
</body>
</html>
