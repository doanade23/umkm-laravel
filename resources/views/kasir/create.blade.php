@extends('layouts.app')

@section('title', 'Tambah Kasir')
@section('page-title', 'Tambah Kasir')

@section('content')
<div class="max-w-xl mx-auto">

    <a href="{{ route('kasir.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-stone-500 hover:text-ink transition mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke daftar kasir
    </a>

    <div class="bg-white border border-stone-200 rounded-2xl p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-leaf-500/10 flex items-center justify-center text-leaf-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
            </div>
            <div>
                <h2 class="font-display text-xl font-semibold text-ink">Tambah Kasir Baru</h2>
                <p class="text-sm text-stone-500">Buat akun untuk kasir yang akan menggunakan sistem.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('kasir.store') }}">
            @csrf
            <x-kasir-form-fields />

            <div class="flex items-center gap-3 mt-7">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold
                               hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    Buat Akun Kasir
                </button>
                <a href="{{ route('kasir.index') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
