<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        )->update(['role' => 'admin']); // pastikan role benar meski sudah ada

        // Akun Kasir demo
        User::firstOrCreate(
            ['username' => 'kasir1'],
            [
                'name'     => 'Budi Kasir',
                'password' => Hash::make('kasir123'),
                'role'     => 'kasir',
            ]
        );

        // Produk contoh
        $produkContoh = [
            ['nama_produk' => 'Kopi Robusta 250gr',    'harga' => 35000, 'stok' => 40],
            ['nama_produk' => 'Keripik Singkong Pedas', 'harga' => 15000, 'stok' => 60],
            ['nama_produk' => 'Sambal Bawang Botol',    'harga' => 22000, 'stok' => 25],
            ['nama_produk' => 'Madu Hutan 500ml',       'harga' => 85000, 'stok' => 12],
            ['nama_produk' => 'Teh Herbal Rempah',      'harga' => 18000, 'stok' => 4],
            ['nama_produk' => 'Kerupuk Udang Mentah',   'harga' => 27000, 'stok' => 0],
        ];

        foreach ($produkContoh as $produk) {
            Produk::firstOrCreate(
                ['nama_produk' => $produk['nama_produk']],
                $produk
            );
        }
    }
}
