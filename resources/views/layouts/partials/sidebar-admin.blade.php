{{-- ===== SIDEBAR ADMIN ===== --}}

{{-- Brand --}}
<div class="h-16 flex items-center gap-2.5 px-5 border-b border-stone-200 shrink-0">
    <div class="w-8 h-8 rounded-lg bg-terracotta-600 flex items-center justify-center shrink-0">
        <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5 12 3l9 6.5M5 9.5V20a1 1 0 0 0 1 1h3.5v-6h5v6H18a1 1 0 0 0 1-1V9.5"/>
        </svg>
    </div>
    <div>
        <p class="font-display font-semibold text-sm leading-tight text-ink">Warung Digital</p>
        <p class="text-[11px] text-terracotta-600 font-medium leading-tight">Administrator</p>
    </div>
</div>

{{-- Navigasi --}}
<nav class="flex-1 px-3 py-4 overflow-y-auto space-y-0.5">

    <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-2">Menu Utama</p>

    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('dashboard') ? 'bg-terracotta-50 text-terracotta-700 font-semibold' : 'text-stone-600 hover:bg-stone-100 hover:text-ink' }}">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12 12 3.75 20.25 12M5.25 9.75v9.75A1.5 1.5 0 0 0 6.75 21h3v-5.25a1.5 1.5 0 0 1 1.5-1.5h1.5a1.5 1.5 0 0 1 1.5 1.5V21h3a1.5 1.5 0 0 0 1.5-1.5V9.75"/>
        </svg>
        Dashboard
        @if(request()->routeIs('dashboard'))
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-terracotta-600"></span>
        @endif
    </a>

    <a href="{{ route('produk.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('produk.*') ? 'bg-terracotta-50 text-terracotta-700 font-semibold' : 'text-stone-600 hover:bg-stone-100 hover:text-ink' }}">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375C2.754 3.75 2.25 4.254 2.25 4.875v1.5c0 .621.504 1.125 1.125 1.125Z"/>
        </svg>
        Kelola Produk
        @if(request()->routeIs('produk.*'))
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-terracotta-600"></span>
        @endif
    </a>

    <a href="{{ route('transaksi.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('transaksi.*') ? 'bg-terracotta-50 text-terracotta-700 font-semibold' : 'text-stone-600 hover:bg-stone-100 hover:text-ink' }}">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M3.75 4.5h16.5a1.5 1.5 0 0 1 1.5 1.5v12a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z"/>
        </svg>
        Transaksi
        @if(request()->routeIs('transaksi.*'))
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-terracotta-600"></span>
        @endif
    </a>

    <a href="{{ route('laporan.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('laporan.*') ? 'bg-terracotta-50 text-terracotta-700 font-semibold' : 'text-stone-600 hover:bg-stone-100 hover:text-ink' }}">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
        </svg>
        Laporan
        @if(request()->routeIs('laporan.*'))
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-terracotta-600"></span>
        @endif
    </a>

    {{-- Divider Manajemen --}}
    <div class="pt-4 pb-1">
        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-2">Manajemen</p>
    </div>

    <a href="{{ route('kasir.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('kasir.*') ? 'bg-terracotta-50 text-terracotta-700 font-semibold' : 'text-stone-600 hover:bg-stone-100 hover:text-ink' }}">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
        </svg>
        Kelola Kasir
        @if(request()->routeIs('kasir.*'))
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-terracotta-600"></span>
        @endif
    </a>

    {{-- Divider Akun --}}
    <div class="pt-4 pb-1">
        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-2">Akun</p>
    </div>

    <a href="{{ route('profil.edit') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('profil.*') ? 'bg-terracotta-50 text-terracotta-700 font-semibold' : 'text-stone-600 hover:bg-stone-100 hover:text-ink' }}">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
        </svg>
        Profil Saya
        @if(request()->routeIs('profil.*'))
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-terracotta-600"></span>
        @endif
    </a>
</nav>

{{-- Notifikasi stok --}}
@include('layouts.partials.notif-stok')

{{-- Footer sidebar Admin --}}
<div class="shrink-0 px-3 py-4 border-t border-stone-200">
    <div class="flex items-center gap-3 px-3 py-2 rounded-xl bg-terracotta-50 mb-2">
        <div class="w-8 h-8 rounded-full bg-terracotta-600 text-white flex items-center justify-center text-xs font-bold shrink-0">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>
        <div class="min-w-0">
            <p class="text-xs font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
            <p class="text-[10px] text-terracotta-600 font-medium">Administrator</p>
        </div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-stone-500 hover:bg-red-50 hover:text-red-600 transition">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/>
            </svg>
            Keluar
        </button>
    </form>
</div>
