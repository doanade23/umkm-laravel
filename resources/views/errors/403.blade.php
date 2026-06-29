<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak</title>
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
        <div class="w-24 h-24 rounded-full bg-terracotta-50 border-2 border-terracotta-100 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-terracotta-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
            </svg>
        </div>

        <p class="text-terracotta-600 font-semibold text-sm tracking-widest uppercase mb-3">Error 403</p>
        <h1 class="font-display text-4xl font-semibold text-ink mb-3">Akses Ditolak</h1>
        <p class="text-stone-500 text-sm leading-relaxed mb-8">
            Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
            Hubungi Admin jika Anda merasa ini adalah kesalahan.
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
            @endauth
        </div>

        <p class="mt-8 text-xs text-stone-400">Warung Digital — Penjualan UMKM</p>
    </div>
</body>
</html>
