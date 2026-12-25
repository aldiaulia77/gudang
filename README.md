# GUDANG

Sistem Informasi Manajemen Gudang berbasis web untuk mencatat barang masuk dan keluar, memantau stok secara otomatis, dan membuat laporan.

![Laravel](https://img.shields.io/badge/Laravel-12-red) ![PHP](https://img.shields.io/badge/PHP-8.3-blue) ![MySQL](https://img.shields.io/badge/MySQL-8-orange) ![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)

## Fitur

- **Dashboard**: total barang, kategori, stok, barang masuk dan keluar, grafik 6 bulan, stok menipis, dan aktivitas terbaru.
- **Data master**: barang (dengan foto dan kode otomatis), kategori, supplier, dan pengguna. Lengkap dengan pencarian, filter kategori, dan pagination.
- **Barang masuk**: nomor transaksi otomatis, stok bertambah otomatis, bisa diedit atau dibatalkan dengan stok disesuaikan kembali.
- **Barang keluar**: stok berkurang otomatis, transaksi ditolak jika stok tidak cukup, bisa diedit atau dibatalkan.
- **Persetujuan barang keluar**: Petugas mengajukan, Admin atau Super Admin menyetujui atau menolak. Stok baru berkurang setelah disetujui.
- **Laporan**: stok, barang masuk, dan barang keluar dengan filter tanggal, barang, dan kategori. Ekspor ke PDF dan Excel serta cetak.
- **Analisis stok**: FIFO, Reorder Point, dan Moving Average.
- **Keamanan**: tiga role dengan pembatasan di level route, password di-hash, proteksi CSRF, validasi input, dan pembatasan login gagal.

## Hak akses

| Fitur | Super Admin | Admin | Petugas |
|---|:---:|:---:|:---:|
| Dashboard | ✔ | ✔ | ✔ |
| Lihat barang | ✔ | ✔ | ✔ |
| Kelola barang, kategori, supplier | ✔ | ✔ | |
| Barang masuk | ✔ | ✔ | ✔ |
| Barang keluar langsung | ✔ | ✔ | |
| Ajukan barang keluar | ✔ | ✔ | ✔ |
| Setujui atau tolak pengajuan | ✔ | ✔ | |
| Edit dan batalkan transaksi | ✔ | ✔ | |
| Laporan dan analisis stok | ✔ | ✔ | |
| Kelola pengguna dan pengaturan | ✔ | | |

## Teknologi

Laravel 12, PHP 8.3, MySQL, Blade, Bootstrap 5.3, Font Awesome 6, Chart.js, SweetAlert2, DomPDF (`barryvdh/laravel-dompdf`), dan Maatwebsite Excel (`maatwebsite/excel`).

## Instalasi singkat (Laragon)

Panduan lengkap ada di [INSTALASI.txt](INSTALASI.txt).

```bash
composer install
copy .env.example .env      # Linux/macOS: cp .env.example .env
php artisan key:generate
# buat database kosong bernama "gudang" di MySQL
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`. Kebutuhan: PHP 8.3 dengan ekstensi `zip`, `gd`, dan `pdo_mysql`.

## Akun contoh

| Role | Email | Password |
|---|---|---|
| Super Admin | `superadmin@gudang.test` | `Gudang123!` |
| Admin | `admin@gudang.test` | `Admin123!` |
| Petugas | `petugas@gudang.test` | `Petugas123!` |

Akun ini hanya untuk percobaan lokal. Ganti passwordnya sebelum dipakai sungguhan.

## Aturan persediaan

- Stok hanya berubah lewat transaksi sehingga selalu ada riwayatnya.
- Semua perubahan stok berjalan dalam database transaction dengan penguncian baris, sehingga stok tidak bisa minus walau ada transaksi bersamaan.
- Transaksi yang dibatalkan tidak dihapus, hanya ditandai, dan stoknya dikembalikan.
- Barang atau pengguna yang sudah punya transaksi tidak bisa dihapus.
- Setiap form membawa token unik untuk mencegah transaksi ganda akibat kirim ulang.

## Struktur database

`users`, `categories`, `suppliers`, `products`, `stock_ins`, `stock_in_details`, `stock_outs`, `stock_out_details`, dan `stock_requests` (pengajuan barang keluar).

## Struktur kode

```
app/Http/Controllers   AppController, MasterController, TrxController,
                       ApprovalController, ExtraController, AnalisisController
app/Http/Middleware    Role (pembatasan hak akses)
app/Models             Product, Category, Supplier, StockIn, StockOut, dll.
database/migrations    struktur tabel
database/seeders       akun awal
resources/views        tampilan Blade
routes/web.php         daftar route dan aturan role
```

## Penulis

Aldi Aulia Ramadhani, Teknik Informatika.
