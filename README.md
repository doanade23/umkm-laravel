# Warung Digital — Penjualan UMKM (Laravel Edition)

Aplikasi penjualan UMKM yang awalnya dibuat dengan PHP native, telah dikonversi penuh
ke **Laravel 11** dengan tampilan modern (Tailwind CSS + Alpine.js).

---

## 1. Apa yang berubah dari kode asli?

| Kode Asli (PHP native)              | Kode Baru (Laravel)                                   |
|--------------------------------------|--------------------------------------------------------|
| Query SQL manual (`mysqli_query`)    | Eloquent ORM — aman dari SQL Injection                |
| Password disimpan polos              | Di-hash dengan Bcrypt (`Hash::make`)                   |
| `session_start()` manual di tiap file| Middleware `auth.umkm` terpusat                        |
| Tidak ada validasi input             | Form Request (`ProdukRequest`, `TransaksiRequest`)     |
| Stok bisa minus saat transaksi       | Validasi stok sebelum transaksi diproses                |
| HTML polos tanpa styling             | UI modern: Tailwind CSS + Alpine.js, responsif          |
| Routing berbasis folder/file         | Routing terpusat di `routes/web.php`                    |
| Insert transaksi & detail terpisah   | Dibungkus `DB::transaction()` agar konsisten            |

---

## 2. Struktur Project

```
umkm-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/      → AuthController, DashboardController, ProdukController, TransaksiController
│   │   ├── Middleware/       → EnsureUserIsLoggedIn, RedirectIfLoggedIn
│   │   └── Requests/         → ProdukRequest, TransaksiRequest (validasi)
│   └── Models/                → User, Produk, Transaksi, DetailTransaksi
├── database/
│   ├── migrations/            → skema tabel (pengganti SQL manual)
│   └── seeders/                → data contoh (admin + produk)
├── resources/views/
│   ├── layouts/                → layout utama + sidebar + flash message
│   ├── auth/login.blade.php
│   ├── dashboard/index.blade.php
│   ├── produk/                 → index, create, edit
│   └── transaksi/index.blade.php
└── routes/web.php              → semua routing aplikasi
```

---

## 3. Langkah Instalasi (di komputer Anda)

> **Prasyarat**: PHP ≥ 8.2, Composer, dan MySQL/MariaDB sudah terpasang.
> Cek dengan `php -v`, `composer -V`, dan `mysql --version`.

### Langkah 1 — Salin project & install dependency

```bash
cd umkm-laravel
composer install
```

Composer akan mengunduh seluruh framework Laravel beserta library pendukung
(folder `vendor/` akan terbentuk otomatis — ini sengaja tidak disertakan
karena ukurannya besar dan harus digenerate sesuai OS Anda).

### Langkah 2 — Siapkan file environment

```bash
cp .env.example .env
php artisan key:generate
```

`key:generate` akan mengisi `APP_KEY` di `.env`, dibutuhkan Laravel untuk enkripsi sesi/cookie.

### Langkah 3 — Buat database

Buat database kosong di MySQL:

```sql
CREATE DATABASE penjualan_umkm;
```

Lalu sesuaikan kredensial di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=penjualan_umkm
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4 — Jalankan migration & seeder

> **Jika ini instalasi baru (database kosong):**
```bash
php artisan migrate --seed
```

> **Jika sebelumnya sudah pernah menjalankan versi tanpa role kasir:**
```bash
php artisan migrate --seed
```
Perintah ini hanya akan menjalankan migration baru (`add_role_to_users_table`) tanpa menghapus data lama, lalu seeder akan memperbarui role akun `admin` yang sudah ada dan menambah akun `kasir1`.

**Akun login demo:**

| Role | Username | Password | Akses |
|------|----------|----------|-------|
| Admin | `admin` | `admin123` | Semua fitur |
| Kasir | `kasir1` | `kasir123` | Transaksi + Lihat produk |

### Langkah 5 — Jalankan server lokal

```bash
php artisan serve
```

Buka browser ke **http://localhost:8000** — Anda akan diarahkan ke halaman login.

---

## 4. Catatan Teknis

- **Tailwind CSS & Alpine.js** dimuat lewat CDN langsung di `layouts/app.blade.php`
  dan `auth/login.blade.php`, sehingga **tidak perlu Node.js/npm build** sama sekali —
  cukup PHP + Composer untuk menjalankan seluruh aplikasi.
- Jika nanti ingin pindah ke Tailwind build lokal (untuk produksi), tinggal jalankan
  `npm install tailwindcss` dan ganti tag `<script src="cdn.tailwindcss.com">`
  dengan file CSS hasil build — strukturnya sudah siap untuk migrasi itu.
- Validasi stok di `TransaksiRequest` mencegah transaksi yang jumlahnya melebihi stok
  tersedia — ini perbaikan dari bug kode asli yang bisa membuat stok menjadi negatif.
- Halaman transaksi punya kalkulasi subtotal *real-time* di sisi klien (Alpine.js)
  sebelum submit, agar kasir bisa melihat estimasi total sebelum menekan "Proses Transaksi".

---

## 5. Troubleshooting Umum

| Masalah | Solusi |
|---|---|
| `SQLSTATE[HY000] [1045] Access denied` | Cek ulang `DB_USERNAME`/`DB_PASSWORD` di `.env` |
| `could not find driver` | Aktifkan ekstensi `pdo_mysql` di `php.ini` |
| Halaman blank / error 500 | Jalankan `php artisan config:clear` lalu cek `storage/logs/laravel.log` |
| Style tidak muncul | Pastikan koneksi internet aktif (Tailwind & Alpine dimuat via CDN) |
| `vendor/autoload.php not found` | Jalankan `composer install` terlebih dahulu |
