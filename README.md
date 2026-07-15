# Suka Kayu

Toko online (e-commerce) sederhana untuk produk kayu, dibangun dengan **Laravel 13** + Blade + Bootstrap 5.

## Fitur

**Toko (storefront)**
- Halaman beranda, daftar produk, filter kategori, detail produk
- Keranjang belanja, checkout, pelacakan pesanan (no. pesanan)
- Registrasi & login pelanggan, profil, riwayat & invoice pesanan

**Admin**
- Dashboard (total produk, kategori, pesanan, pendapatan)
- Master Barang (CRUD + atur stok) & Kategori (CRUD)
- Manajemen Pemesanan (ubah status: pending → paid → processing → shipped → completed / cancelled)
- Laporan Penjualan (filter tanggal, best-seller)
- Pengaturan & Header Banner

## Teknologi
- PHP 8.3+, Laravel 13
- MySQL / MariaDB (default)
- Blade + Bootstrap 5.3 + Bootstrap Icons
- Auth manual (session), role `user` | `admin`

## Instalasi Lokal (MySQL)

```bash
git clone <repo-url> suka-kayu
cd suka-kayu
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL lokal, lalu isi di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=suka_kayu
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan serve
```

Login admin: seeder membuat user `admin@sukakayu.com` (cek `database/seeders/DatabaseSeeder.php` untuk password, atau buat manual).

## Deploy ke Shared Hosting (cPanel)

1. **Upload file**
   - Upload seluruh isi project ke folder `public_html` (atau subdomain).
   - Arahkan **document root ke folder `public/`** (bukan root project). Jika tidak bisa mengubah document root, pindahkan isi `public/` ke `public_html` dan sesuaikan path di `public/index.php` (`../vendor/autoload.php` dan `../bootstrap/app.php`).

2. **Composer**
   - Jalankan `composer install --no-dev --optimize-autoloader` via SSH, atau upload `vendor/` hasil `composer install` di lokal.

3. **Buat database MySQL** di cPanel → MySQL Databases, lalu buat user & beri hak akses penuh.

4. **Setup `.env`** di server (file `.env` tidak ikut ter-upload dari git, buat manual):
   ```dotenv
   APP_NAME=SukaKayu
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.com

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=nama_db_cpanel
   DB_USERNAME=user_db_cpanel
   DB_PASSWORD=password_db_cpanel
   ```
   Lalu generate key:
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi & seeder**:
   ```bash
   php artisan migrate --force --seed
   ```

6. **Storage & cache**:
   ```bash
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

7. **Permission folder** (jika perlu):
   - `storage/` dan `bootstrap/cache/` → writable (755/775).

8. **Buat admin**: daftar lewat `/register` lalu ubah `role` jadi `admin` di tabel `users` via phpMyAdmin, atau buat seeder khusus.

## Struktur Penting

```
app/Http/Controllers/Admin/   # controller admin (dashboard, produk, kategori, pesanan, laporan, banner, pengaturan)
app/Http/Controllers/         # storefront: Store, Cart, Checkout, Order, Auth, Profile
app/Models/                   # User, Product, Category, Order, OrderItem, Setting, Banner
resources/views/admin/        # view admin
resources/views/store/        # view toko
routes/web.php                # semua route web
```

## Catatan
- `.env` sengaja di-ignore dari git — jangan commit kredensial database produksi.
- Database default sudah diatur ke **MySQL** (bukan SQLite) agar kompatibel shared hosting.
- `SESSION_DRIVER=database` — tabel `sessions` otomatis dibuat saat migrate.
