<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Warung Latar Umah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#1C1917',
                        paper: '#FFFBF5',
                        terracotta: { 50:'#FDF4ED', 100:'#FAE6D3', 400:'#D88A4B', 600:'#B45309', 700:'#92400E' },
                        leaf: { 500:'#22C55E', 600:'#15803D' },
                        stone: { 50:'#FAFAF9', 100:'#F5F5F4', 200:'#E7E5E4', 400:'#A8A29E', 500:'#78716C', 600:'#57534E', 700:'#44403C' },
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
<body class="h-full font-sans antialiased">
<div class="min-h-full grid lg:grid-cols-2">

    {{-- Panel kiri: branding --}}
    <div class="hidden lg:flex flex-col justify-between bg-ink text-paper p-12 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-terracotta-600/20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full bg-leaf-600/10 blur-3xl"></div>

        <div class="relative flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg bg-terracotta-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5 12 3l9 6.5M5 9.5V20a1 1 0 0 0 1 1h3.5v-6h5v6H18a1 1 0 0 0 1-1V9.5"/></svg>
            </div>
            <span class="font-display font-semibold text-lg">Warung Latar Umah</span>
        </div>

        <div class="relative max-w-md">
            <p class="font-display text-4xl leading-tight font-medium italic text-stone-200">
                "Setiap transaksi tercatat rapi, setiap stok terpantau jelas."
            </p>
            <p class="mt-5 text-stone-400 text-sm leading-relaxed">
                Kelola produk dan transaksi UMKM Anda dalam satu sistem yang sederhana,
                cepat, dan dapat diandalkan
            </p>
        </div>

        <p class="relative text-xs text-stone-500">© {{ date('Y') }} Warung Latar Umah. Aplikasi Penjualan UMKM.</p>
    </div>

    {{-- Panel kanan: form login --}}
    <div class="flex items-center justify-center p-6 sm:p-12 bg-paper">
        <div class="w-full max-w-sm">
            <div class="lg:hidden flex items-center gap-2.5 mb-10 justify-center">
                <div class="w-9 h-9 rounded-lg bg-terracotta-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5 12 3l9 6.5M5 9.5V20a1 1 0 0 0 1 1h3.5v-6h5v6H18a1 1 0 0 0 1-1V9.5"/></svg>
                </div>
                <span class="font-display font-semibold text-lg text-ink">Warung Latar Umah</span>
            </div>

            <h1 class="font-display text-2xl font-semibold text-ink">Selamat datang kembali</h1>
            <p class="mt-1.5 text-sm text-stone-500">Masuk ke akun admin untuk mengelola toko</p>

            @if (session('success'))
                <div class="mt-5 px-4 py-3 rounded-xl bg-leaf-500/10 border border-leaf-500/20 text-leaf-600 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 px-4 py-3 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-stone-700 mb-1.5">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" autofocus required
                           placeholder="admin"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm text-ink placeholder:text-stone-400
                                  focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm text-ink placeholder:text-stone-400
                                  focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                </div>

                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold
                               hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20">
                    Masuk
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </button>
            </form>

            <p class="mt-8 text-center text-xs text-stone-400">
                Demo akun: <span class="font-mono text-stone-600">admin</span> / <span class="font-mono text-stone-600">admin123</span>
            </p>
        </div>
    </div>
</div>
</body>
</html>
