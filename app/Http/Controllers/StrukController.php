<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StrukController extends Controller
{
    /**
     * Tampilkan halaman struk untuk dicetak.
     * Kasir hanya bisa cetak struk miliknya sendiri.
     * Admin bisa cetak struk siapapun.
     */
    public function show(Transaksi $transaksi): View
    {
        if (auth()->user()->isKasir() && $transaksi->id_user !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke struk ini.');
        }

        $transaksi->load(['detail.produk', 'user']);

        return view('struk.show', compact('transaksi'));
    }
}
