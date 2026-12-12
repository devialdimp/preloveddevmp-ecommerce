<!-- DEVMP SOLUTIONS -->
# PrelovedDEVMP E-Commerce

Aplikasi e-commerce berbasis web yang dikembangkan menggunakan Laravel untuk mendukung aktivitas jual beli produk preloved. Aplikasi ini menyediakan antarmuka pelanggan untuk berbelanja serta sistem administrasi untuk mengelola kebutuhan operasional toko.

## Fitur Utama

### Customer
- Registrasi dan login pelanggan.
- Melihat halaman beranda.
- Menjelajahi katalog produk.
- Melihat detail produk.
- Menambahkan produk ke keranjang.
- Mengelola keranjang belanja.
- Melakukan checkout.
- Mengelola pesanan.

### Administrator
- Login administrator.
- Dashboard administrasi.
- Manajemen stok barang.
- Manajemen kategori produk.
- Manajemen satuan barang.

## Tech Stack

- **Framework:** Laravel 10
- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Build Tool:** Vite
- **Dependency Manager:** Composer & NPM

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP >= 8.1
- Composer
- MySQL
- Node.js dan NPM
- Git

## Instalasi

Ikuti langkah berikut untuk menjalankan project di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/devialdimp/preloveddevmp-ecommerce.git
```

Masuk ke direktori project:

```bash
cd preloveddevmp-ecommerce
```

### 2. Install Dependencies

Install dependency Laravel menggunakan Composer:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
copy .env.example .env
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

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL masing-masing.

### 5. Migrasi Database

Jalankan perintah berikut untuk membuat tabel database:

```bash
php artisan migrate
```

### 6. Build Frontend

Jalankan perintah berikut untuk membangun asset frontend:

```bash
npm run build
```

### 7. Jalankan Project

Jalankan server Laravel:

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Menjalankan Mode Development

Jika ingin menjalankan frontend dalam mode development, gunakan:

```bash
npm run dev
```

Kemudian jalankan server Laravel pada terminal terpisah:

```bash
php artisan serve
```

## Catatan

- Pastikan konfigurasi database sudah benar sebelum menjalankan migrasi.
- File `.env` tidak disertakan dalam repository dan harus dibuat secara mandiri.
- Pastikan seluruh dependencies sudah terinstal sebelum menjalankan aplikasi.

## Developer

**DEVMP Solutions**

Developed by DEVMP Solutions or Devialdi Maisa Putra.

GitHub: [@devialdimp](https://github.com/devialdimp)

---

© 2026 DEVMP Solutions. All Rights Reserved.
