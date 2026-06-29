<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransaksiRequest;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(): View
    {
        $produk = Produk::where('stok', '>', 0)->orderBy('nama_produk')->get();

        $query = Transaksi::with(['user', 'detail.produk'])->latest('tanggal');

        if (auth()->user()->isKasir()) {
            $query->where('id_user', auth()->id());
        }

        $riwayat = $query->paginate(10);

        return view('transaksi.index', compact('produk', 'riwayat'));
    }

    /**
     * Proses transaksi multi-item.
     * Semua item dimasukkan dalam 1 transaksi, dibungkus DB::transaction.
     */
    public function store(TransaksiRequest $request): RedirectResponse
    {
        $items  = $request->input('items');
        $total  = 0;
        $detail = [];

        // Hitung total dan siapkan detail
        foreach ($items as $item) {
            $produk   = Produk::findOrFail($item['produk_id']);
            $jumlah   = (int) $item['jumlah'];
            $subtotal = $produk->harga * $jumlah;
            $total   += $subtotal;

            $detail[] = [
                'produk'       => $produk,
                'jumlah'       => $jumlah,
                'harga_satuan' => $produk->harga,
                'subtotal'     => $subtotal,
            ];
        }

        $transaksi = null;

        DB::transaction(function () use ($total, $detail, &$transaksi) {
            $transaksi = Transaksi::create([
                'tanggal' => now(),
                'total'   => $total,
                'id_user' => auth()->id(),
            ]);

            foreach ($detail as $d) {
                $transaksi->detail()->create([
                    'id_produk'    => $d['produk']->id_produk,
                    'jumlah'       => $d['jumlah'],
                    'harga_satuan' => $d['harga_satuan'],
                    'subtotal'     => $d['subtotal'],
                ]);

                // Kurangi stok masing-masing produk
                $d['produk']->decrement('stok', $d['jumlah']);
            }
        });

        $jumlahItem = count($detail);

        return redirect()
            ->route('struk.show', $transaksi)
            ->with('success', "Transaksi berhasil! {$jumlahItem} item terjual.");
    }
}
