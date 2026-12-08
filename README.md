# ☕ Coffee Corner — Sistem Pemesanan Online Kedai Kopi

Proyek Tugas Akhir mata kuliah **Pemrograman Web** (UIN Saizu).

- **Nama:** Asma Abdulqawi Sultan
- **NIM:** 254110601143
- **Teknologi:** PHP, MySQL, JavaScript, Bootstrap 5 (HTML, CSS)

Seluruh operasi database (CRUD) memakai **Class `Database`** dari `config.php` yang dipelajari di perkuliahan.

## Fitur

**Pelanggan**
- Melihat menu, mencari, dan memfilter berdasarkan kategori
- Detail produk dan keranjang belanja
- Checkout (ambil di tempat, makan di tempat, atau diantar) dan struk pesanan
- Daftar akun, masuk, dan keluar

**Admin (`/admin`)**
- Dasbor ringkasan (jumlah pesanan, pendapatan, menu terlaris)
- CRUD menu/produk dengan unggah gambar
- CRUD kategori
- Melihat pesanan dan mengubah statusnya

## Cara Menjalankan di Komputer (XAMPP / Laragon)

1. Letakkan folder proyek di `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan **Apache** dan **MySQL**.
3. Buka phpMyAdmin, buat database bernama `cafe_db`, lalu **Import** file `database.sql` ke dalamnya.
4. Sesuaikan koneksi di `config.php` (`$username`, `$password`, `$dbname`). Di XAMPP biasanya password kosong (`""`).
5. Buka `http://localhost/coffee-corner/` di browser.

## Akun Percobaan

| Peran | Email | Password |
|---|---|---|
| Admin | admin@coffeecorner.id | admin123 |
| Pelanggan | pelanggan@coffeecorner.id | 123456 |

Halaman login admin: `/admin/login.php`

## Struktur Folder

```
coffee-corner/
├── admin/        # Panel admin (dasbor, produk, kategori, pesanan)
├── api/          # Endpoint keranjang (AJAX)
├── assets/       # CSS dan JavaScript
├── includes/     # Header, footer, dan fungsi bantu (app.php)
├── uploads/      # Gambar produk yang diunggah
├── config.php    # Class Database (koneksi dan fungsi CRUD)
├── database.sql  # Struktur dan data awal database
└── *.php         # Halaman pelanggan (index, menu, cart, checkout, dll.)
```

## Penggunaan Class Database

Class `Database` ada di `config.php`. File `includes/app.php` berisi fungsi pendek yang memanggil class tersebut (`db_all`, `db_get`, `db_insert`, `db_update`, `db_delete`, `db_count`, `db_sql`).

| Fungsi Class | Digunakan di |
|---|---|
| `show` (tampil semua) | `menu.php`, `admin/orders.php`, `admin/categories.php` |
| `getWhere` / `get` (dengan kondisi) | `login.php`, `product.php`, `admin/product-form.php` |
| `insert` (tambah) | `register.php`, `checkout.php`, `admin/product-form.php`, `admin/categories.php` |
| `save` (ubah) | `admin/product-form.php`, `admin/categories.php`, `admin/orders.php` |
| `del` (hapus) | `admin/products.php`, `admin/categories.php` |
| `countWhere` | `index.php`, `admin/index.php` |
| `sql` (query khusus) | `index.php`, `menu.php`, `admin/index.php` |

## Hosting (InfinityFree)

1. Buat database MySQL di panel hosting, catat host, username, password, dan nama database.
2. Import `database.sql` lewat phpMyAdmin hosting.
3. Salin `config.local.example.php` menjadi `config.local.php`, lalu isi dengan data database hosting. File ini tidak ikut ke GitHub (lihat `.gitignore`).
4. Unggah semua file ke folder `htdocs` hosting.

## Catatan Keamanan

- Password disimpan terenkripsi dengan `password_hash`.
- Form dilindungi token CSRF.
- Unggahan gambar divalidasi (jenis dan ukuran maksimal 2 MB).
- `config.local.php` tidak diunggah ke repository publik.
