<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        if (auth()->user()->isAdmin()) {
            return $this->dashboardAdmin();
        }

        return $this->dashboardKasir();
    }

    private function dashboardAdmin(): View
    {
        $totalProduk  = Produk::count();
        $stokMenipis  = Produk::where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $stokHabis    = Produk::where('stok', '<=', 0)->count();

        $totalTransaksiHariIni = Transaksi::whereDate('tanggal', today())->count();
        $omzetHariIni          = Transaksi::whereDate('tanggal', today())->sum('total');
        $omzetBulanIni         = Transaksi::whereMonth('tanggal', now()->month)
                                    ->whereYear('tanggal', now()->year)
                                    ->sum('total');

        $transaksiTerbaru = Transaksi::with(['user', 'detail.produk'])
            ->latest('tanggal')
            ->take(5)
            ->get();

        $produkTerlaris = Produk::withSum('detailTransaksi as total_terjual', 'jumlah')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalProduk', 'stokMenipis', 'stokHabis',
            'totalTransaksiHariIni', 'omzetHariIni', 'omzetBulanIni',
            'transaksiTerbaru', 'produkTerlaris',
        ));
    }

    private function dashboardKasir(): View
    {
        $userId = auth()->id();

        // Statistik pribadi kasir
        $transaksiHariIni = Transaksi::where('id_user', $userId)
            ->whereDate('tanggal', today())
            ->count();

        $omzetHariIni = Transaksi::where('id_user', $userId)
            ->whereDate('tanggal', today())
            ->sum('total');

        $transaksiMingguIni = Transaksi::where('id_user', $userId)
            ->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $omzetBulanIni = Transaksi::where('id_user', $userId)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total');

        $totalTransaksiSaya = Transaksi::where('id_user', $userId)->count();

        // Grafik omzet kasir 6 bulan
        $grafikBulanan = collect(range(5, 0))->map(function ($i) use ($userId) {
            $bulan = now()->subMonths($i);
            return [
                'label' => $bulan->translatedFormat('M'),
                'omzet' => (float) Transaksi::where('id_user', $userId)
                    ->whereYear('tanggal', $bulan->year)
                    ->whereMonth('tanggal', $bulan->month)
                    ->sum('total'),
            ];
        });

        // 5 transaksi terbaru milik kasir
        $transaksiTerbaru = Transaksi::with(['detail.produk'])
            ->where('id_user', $userId)
            ->latest('tanggal')
            ->take(5)
            ->get();

        // Stok produk (info saja, kasir tidak bisa edit)
        $produkTersedia = Produk::where('stok', '>', 0)->count();
        $produkHabis    = Produk::where('stok', '<=', 0)->count();

        return view('dashboard.kasir', compact(
            'transaksiHariIni', 'omzetHariIni',
            'transaksiMingguIni', 'omzetBulanIni',
            'totalTransaksiSaya', 'grafikBulanan',
            'transaksiTerbaru', 'produkTersedia', 'produkHabis',
        ));
    }
}
