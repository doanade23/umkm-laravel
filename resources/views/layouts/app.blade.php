<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Warung Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#1C1917',
                        paper: '#FFFBF5',
                        terracotta: { 50:'#FDF4ED', 100:'#FAE6D3', 400:'#D88A4B', 600:'#B45309', 700:'#92400E' },
                        leaf: { 50:'#F0FDF4', 100:'#DCFCE7', 500:'#22C55E', 600:'#15803D', 700:'#166534' },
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

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #E7E5E4; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #D6D3D1; }
        body { font-feature-settings: "tnum" on, "lnum" on; }
    </style>
    @stack('styles')
</head>
<body class="h-full bg-stone-50 text-ink font-sans antialiased">
<div class="flex h-full" x-data="{ sidebarOpen: false }">

    {{-- ===== Sidebar Desktop (hanya tampil di lg ke atas) ===== --}}
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 border-r border-stone-200 bg-paper z-20">
        @if(auth()->user()->isAdmin())
            @include('layouts.partials.sidebar-admin')
        @else
            @include('layouts.partials.sidebar-kasir')
        @endif
    </aside>

    {{-- ===== Sidebar Mobile (slide-over, hanya tampil saat sidebarOpen = true) ===== --}}
    <div x-show="sidebarOpen" x-cloak class="lg:hidden fixed inset-0 z-40">
        {{-- Overlay --}}
        <div class="absolute inset-0 bg-ink/40"
             @click="sidebarOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>
        {{-- Panel sidebar --}}
        <aside class="absolute inset-y-0 left-0 w-72 bg-paper border-r border-stone-200 flex flex-col z-50"
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-150"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full">
            @if(auth()->user()->isAdmin())
                @include('layouts.partials.sidebar-admin')
            @else
                @include('layouts.partials.sidebar-kasir')
            @endif
        </aside>
    </div>

    {{-- ===== Konten Utama ===== --}}
    <div class="flex-1 flex flex-col lg:pl-64 min-h-full">

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex items-center gap-3 h-16 px-4 sm:px-6 border-b border-stone-200 bg-paper/90 backdrop-blur">
            {{-- Tombol buka sidebar (mobile) --}}
            <button @click="sidebarOpen = true"
                    class="lg:hidden -ml-1 p-2 rounded-lg text-stone-600 hover:bg-stone-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
                </svg>
            </button>

            <h1 class="text-sm font-semibold text-stone-700">@yield('page-title', 'Dashboard')</h1>

            <div class="ml-auto flex items-center gap-3">
                {{-- Tanggal --}}
                <div class="hidden sm:flex items-center gap-2 text-xs text-stone-500">
                    <span class="w-1.5 h-1.5 rounded-full bg-leaf-500"></span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <div class="w-px h-6 bg-stone-200 hidden sm:block"></div>
                {{-- Info user --}}
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full {{ auth()->user()->isAdmin() ? 'bg-terracotta-600' : 'bg-leaf-600' }} text-white flex items-center justify-center text-xs font-semibold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-medium text-stone-700 leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] {{ auth()->user()->isAdmin() ? 'text-terracotta-600' : 'text-leaf-600' }} leading-tight">
                            {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-4 sm:px-6 pt-4">
            @include('layouts.partials.flash')
        </div>

        {{-- Konten halaman --}}
        <main class="flex-1 px-4 sm:px-6 py-6">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="px-4 sm:px-6 py-4 text-center text-xs text-stone-400 border-t border-stone-200">
            Warung Digital — Aplikasi Penjualan UMKM
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
