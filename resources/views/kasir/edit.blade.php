@extends('layouts.app')

@section('title', 'Edit Kasir')
@section('page-title', 'Edit Kasir')

@section('content')
<div class="max-w-xl mx-auto">

    <a href="{{ route('kasir.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-stone-500 hover:text-ink transition mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke daftar kasir
    </a>

    <div class="bg-white border border-stone-200 rounded-2xl p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-terracotta-50 flex items-center justify-center text-terracotta-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
            </div>
            <div>
                <h2 class="font-display text-xl font-semibold text-ink">Edit Akun Kasir</h2>
                <p class="text-sm text-stone-500">Perbarui data untuk <strong>{{ $kasir->name }}</strong>.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('kasir.update', $kasir) }}">
            @csrf
            @method('PUT')
            <x-kasir-form-fields :kasir="$kasir" />

            <div class="flex items-center gap-3 mt-7">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold
                               hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    Simpan Perubahan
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
