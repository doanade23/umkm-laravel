<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdukRequest;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    /**
     * Daftar produk — Admin & Kasir bisa melihat.
     */
    public function index(Request $request): View
    {
        $produk = Produk::query()
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('nama_produk', 'like', '%'.$request->input('cari').'%');
            })
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        return view('produk.index', compact('produk'));
    }

    /**
     * Form tambah — hanya Admin.
     */
    public function create(): View
    {
        abort_if(auth()->user()->isKasir(), 403, 'Akses ditolak.');

        return view('produk.create');
    }

    /**
     * Simpan produk baru — hanya Admin.
     */
    public function store(ProdukRequest $request): RedirectResponse
    {
        abort_if(auth()->user()->isKasir(), 403, 'Akses ditolak.');

        Produk::create($request->validated());

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Form edit — hanya Admin.
     */
    public function edit(Produk $produk): View
    {
        abort_if(auth()->user()->isKasir(), 403, 'Akses ditolak.');

        return view('produk.edit', compact('produk'));
    }

    /**
     * Update produk — hanya Admin.
     */
    public function update(ProdukRequest $request, Produk $produk): RedirectResponse
    {
        abort_if(auth()->user()->isKasir(), 403, 'Akses ditolak.');

        $produk->update($request->validated());

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus produk — hanya Admin.
     */
    public function destroy(Produk $produk): RedirectResponse
    {
        abort_if(auth()->user()->isKasir(), 403, 'Akses ditolak.');

        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
