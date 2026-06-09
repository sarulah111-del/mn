# NusaBeli — Toko Online PHP

## Struktur File
```
nusabeli/
├── index.php          ← Halaman Login
├── register.php       ← Halaman Daftar
├── shop.php           ← Halaman Toko
├── logout.php         ← Proses Logout
├── includes/
│   ├── config.php     ← Konfigurasi & session
│   └── products.php   ← Data produk & helper
├── assets/
│   ├── css/style.css  ← Semua styling
│   └── js/app.js      ← Keranjang & interaksi
```

## Cara Menjalankan

### Dengan XAMPP / Laragon / WAMP
1. Salin folder `nusabeli` ke `htdocs/` (XAMPP) atau `www/` (Laragon)
2. Buka browser: `http://localhost/nusabeli`

### Dengan PHP Built-in Server
```bash
cd nusabeli
php -S localhost:8000
```
Buka: `http://localhost:8000`

## Akun Demo
| Email | Kata Sandi |
|-------|-----------|
| user@nusabeli.com | 12345 |
| admin@nusabeli.com | admin123 |

## Koneksi Database (Opsional)
Edit `includes/config.php` dan aktifkan baris koneksi MySQL:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nusabeli');
```

## Fitur
- ✅ Login dengan validasi PHP session
- ✅ Halaman register dengan validasi
- ✅ Proteksi halaman shop (redirect jika belum login)
- ✅ Filter produk per kategori (server-side)
- ✅ Pencarian produk (server-side)
- ✅ Keranjang belanja (localStorage)
- ✅ Wishlist toggle
- ✅ Logout
- ✅ Siap koneksi MySQL
