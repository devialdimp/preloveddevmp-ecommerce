# PrelovedDevMP E-Commerce

PrelovedDevMP E-Commerce adalah aplikasi jual beli produk preloved berbasis website yang dibangun menggunakan Laravel 10. Aplikasi ini menyediakan fitur untuk pelanggan dalam menjelajahi dan membeli produk, serta panel administrasi untuk mengelola operasional toko.

## Fitur Utama

### Customer
- Registrasi dan login pelanggan.
- Melihat halaman beranda.
- Melihat katalog produk.
- Melihat detail produk.
- Menambahkan produk ke keranjang belanja.
- Mengelola keranjang belanja.
- Melakukan checkout.
- Mengelola pesanan.

### Administrator
- Dashboard administrasi.
- Manajemen stok barang.
- Manajemen kategori produk.
- Manajemen satuan barang.
- Pengelolaan data melalui panel administrasi.

## Teknologi

- **Framework:** Laravel 10
- **Backend:** PHP
- **Database:** MySQL
- **Template Admin:** AdminLTE
- **Frontend:** Blade Template, HTML, CSS, JavaScript
- **CSS Framework:** Bootstrap
- **Dependency Manager:** Composer

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP >= 8.1
- Composer
- MySQL
- Web Browser

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/devialdimp/preloveddevmp-ecommerce.git
```

Masuk ke direktori project:

```bash
cd preloveddevmp-ecommerce
```

### 2. Install Dependencies

Jalankan perintah berikut untuk menginstal dependencies Laravel:

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

**Windows (PowerShell):**
```powershell
Copy-Item .env.example .env
```

**Linux / macOS:**
```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database baru melalui MySQL atau phpMyAdmin.

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=preloveddevmp
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan konfigurasi dengan database lokal masing-masing.

### 5. Migrasi Database

Jalankan perintah:

```bash
php artisan migrate
```

### 6. Jalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Catatan

- Pastikan Composer dan MySQL sudah terpasang.
- Pastikan konfigurasi database pada `.env` sudah sesuai.
- Asset AdminLTE menggunakan file yang tersedia pada direktori publik project.
- Tidak memerlukan proses kompilasi frontend menggunakan Vite untuk menjalankan aplikasi.

## Developer

**DEVMP Solutions**

Developed by Devialdi Maisa Putra.

GitHub: [@devialdimp](https://github.com/devialdimp)

Repository: [PrelovedDevMP E-Commerce](https://github.com/devialdimp/preloveddevmp-ecommerce)

---

© 2026 DEVMP Solutions. All Rights Reserved.
