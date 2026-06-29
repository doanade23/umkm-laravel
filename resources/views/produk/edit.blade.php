@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-xl mx-auto">

    <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-1.5 text-sm text-stone-500 hover:text-ink transition mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke daftar produk
    </a>

    <div class="bg-white border border-stone-200 rounded-2xl p-6 sm:p-8">
        <h2 class="font-display text-xl font-semibold text-ink">Edit Produk</h2>
        <p class="text-sm text-stone-500 mt-1 mb-6">Perbarui detail untuk "{{ $produk->nama_produk }}".</p>

        <form method="POST" action="{{ route('produk.update', $produk) }}">
            @csrf
            @method('PUT')
            <x-produk-form-fields :produk="$produk" />

            <div class="flex items-center gap-3 mt-7">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-terracotta-600 text-white text-sm font-semibold hover:bg-terracotta-700 active:scale-[0.99] transition shadow-sm shadow-terracotta-600/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('produk.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-stone-600 hover:bg-stone-100 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
