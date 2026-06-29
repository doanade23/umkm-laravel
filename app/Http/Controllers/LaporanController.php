<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $dari  = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));

        if (auth()->user()->isAdmin()) {
            return $this->laporanAdmin($dari, $sampai);
        }

        return $this->laporanKasir($dari, $sampai);
    }

    // ----------------------------------------------------------------
    // Laporan Admin: omzet total, grafik bulanan, ringkasan per kasir
    // ----------------------------------------------------------------
    private function laporanAdmin(string $dari, string $sampai): View
    {
        // Ringkasan periode
        $totalOmzet = Transaksi::whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->sum('total');

        $totalTransaksi = Transaksi::whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->count();

        $rataPerTransaksi = $totalTransaksi > 0 ? $totalOmzet / $totalTransaksi : 0;

        // Grafik omzet 6 bulan terakhir (untuk chart)
        $grafikBulanan = collect();
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $omzet = Transaksi::whereYear('tanggal', $bulan->year)
                ->whereMonth('tanggal', $bulan->month)
                ->sum('total');
            $grafikBulanan->push([
                'label' => $bulan->translatedFormat('M Y'),
                'omzet' => (float) $omzet,
            ]);
        }

        // Ringkasan per kasir dalam periode
        $perKasir = User::where('role', 'kasir')
            ->withCount(['transaksi as jumlah_transaksi' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59']);
            }])
            ->withSum(['transaksi as total_omzet' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59']);
            }], 'total')
            ->get();

        // Daftar transaksi dalam periode (untuk tabel detail)
        $transaksi = Transaksi::with(['user', 'detail.produk'])
            ->whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('laporan.admin', compact(
            'dari', 'sampai',
            'totalOmzet', 'totalTransaksi', 'rataPerTransaksi',
            'grafikBulanan', 'perKasir', 'transaksi'
        ));
    }

    // ----------------------------------------------------------------
    // Laporan Kasir: hanya transaksi milik sendiri
    // ----------------------------------------------------------------
    private function laporanKasir(string $dari, string $sampai): View
    {
        $userId = auth()->id();

        $totalOmzetSaya = Transaksi::where('id_user', $userId)
            ->whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->sum('total');

        $totalTransaksiSaya = Transaksi::where('id_user', $userId)
            ->whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->count();

        $rataPerTransaksi = $totalTransaksiSaya > 0 ? $totalOmzetSaya / $totalTransaksiSaya : 0;

        // Grafik omzet saya 6 bulan terakhir
        $grafikBulanan = collect();
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $omzet = Transaksi::where('id_user', $userId)
                ->whereYear('tanggal', $bulan->year)
                ->whereMonth('tanggal', $bulan->month)
                ->sum('total');
            $grafikBulanan->push([
                'label' => $bulan->translatedFormat('M Y'),
                'omzet' => (float) $omzet,
            ]);
        }

        $transaksi = Transaksi::with(['detail.produk'])
            ->where('id_user', $userId)
            ->whereBetween('tanggal', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('laporan.kasir', compact(
            'dari', 'sampai',
            'totalOmzetSaya', 'totalTransaksiSaya', 'rataPerTransaksi',
            'grafikBulanan', 'transaksi'
        ));
    }
}
