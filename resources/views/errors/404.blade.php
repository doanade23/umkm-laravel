<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#1C1917',
                        paper: '#FFFBF5',
                        terracotta: { 50:'#FDF4ED', 100:'#FAE6D3', 600:'#B45309', 700:'#92400E' },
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
</head>
<body class="h-full bg-paper font-sans antialiased flex items-center justify-center p-6">
    <div class="text-center max-w-md">

        {{-- Ilustrasi --}}
        <div class="relative mx-auto w-32 h-32 mb-6">
            <div class="w-32 h-32 rounded-full bg-stone-100 flex items-center justify-center">
                <svg class="w-14 h-14 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
            </div>
            <div class="absolute -top-1 -right-1 w-10 h-10 rounded-full bg-terracotta-600 text-white flex items-center justify-center">
                <span class="text-lg font-bold">?</span>
            </div>
        </div>

        <p class="text-stone-400 font-semibold text-sm tracking-widest uppercase mb-3">Error 404</p>
        <h1 class="font-display text-4xl font-semibold text-ink mb-3">Halaman Tidak Ditemukan</h1>
        <p class="text-stone-500 text-sm leading-relaxed mb-8">
            Halaman yang Anda cari tidak ada atau sudah dipindahkan.
            Mungkin ada kesalahan pengetikan pada URL?
        </p>

        <div class="flex items-center justify-center gap-3">
            <a href="{{ url()->previous() }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-stone-200 bg-white text-sm font-medium text-stone-600 hover:bg-stone-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                Kembali
            </a>
            @auth
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12 12 3.75 20.25 12M5.25 9.75v9.75A1.5 1.5 0 0 0 6.75 21h3v-5.25a1.5 1.5 0 0 1 1.5-1.5h1.5a1.5 1.5 0 0 1 1.5 1.5V21h3a1.5 1.5 0 0 0 1.5-1.5V9.75"/></svg>
                    Ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 transition">
                    Login
                </a>
            @endauth
        </div>

        <p class="mt-8 text-xs text-stone-400">Warung Digital — Penjualan UMKM</p>
    </div>
</body>
</html>
