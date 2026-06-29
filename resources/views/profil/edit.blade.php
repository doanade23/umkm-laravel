@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div>
        <h2 class="font-display text-2xl font-semibold text-ink">Profil Saya</h2>
        <p class="text-sm text-stone-500 mt-1">Kelola informasi akun dan keamanan login Anda.</p>
    </div>

    {{-- Info akun --}}
    <div class="bg-white border border-stone-200 rounded-2xl p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-terracotta-600 text-white flex items-center justify-center text-2xl font-display font-semibold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-semibold text-ink text-lg">{{ $user->name }}</p>
                <p class="text-sm text-stone-500">@{{ $user->username }}</p>
                <span class="inline-flex mt-1 text-xs font-medium px-2 py-0.5 rounded-full
                    {{ $user->isAdmin() ? 'bg-terracotta-100 text-terracotta-700' : 'bg-leaf-500/10 text-leaf-700' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('profil.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Nama Lengkap</label>
                <input type="text" id="name" name="name" required
                       value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm
                              focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-stone-700 mb-1.5">Username</label>
                <input type="text" id="username" name="username" required
                       value="{{ old('username', $user->username) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm
                              focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                @error('username') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-stone-100">
                <p class="text-sm font-semibold text-ink mb-4">Ubah Password</p>

                <div class="space-y-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-stone-700 mb-1.5">
                            Password Baru <span class="text-stone-400 font-normal">(kosongkan jika tidak diubah)</span>
                        </label>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 6 karakter"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                        @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-stone-700 mb-1.5">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi password baru"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-sm placeholder:text-stone-400
                                      focus:outline-none focus:ring-2 focus:ring-terracotta-600/30 focus:border-terracotta-600 transition">
                        @error('password_confirmation') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold
                               hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
