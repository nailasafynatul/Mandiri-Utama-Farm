# 🐄 Mandiri Utama Farm

Website **Sistem Informasi Pemesanan Online Mandiri Utama Farm** berbasis **Laravel** yang dikembangkan sebagai solusi digital untuk membantu proses pemasaran, pemesanan, pembayaran, dan pengelolaan produk peternakan secara lebih efektif dan efisien.

---

# 🗂️ Overview

Mandiri Utama Farm merupakan usaha peternakan sapi yang bergerak di bidang penggemukan sapi, jual beli bakalan sapi, sapi potong, sapi perah, serta penjualan produk pendukung peternakan. Website ini dibangun untuk mempermudah pelanggan memperoleh informasi produk, melakukan pemesanan secara online, serta membantu pemilik usaha dalam mengelola produk dan pesanan.

| Informasi | Detail |
|------------|--------|
| **Nama Project** | Mandiri Utama Farm |
| **Jenis Sistem** | Sistem Informasi Pemesanan Online |
| **Tech Stack** | Laravel, PHP, MySQL, Livewire Volt, Tailwind CSS, Filament |
| **Repository** | https://github.com/nailasafynatul/Mandiri-Utama-Farm |
| **Live URL** | — |
| **Status** | ✅ Completed (Academic Project) |

---

# ✨ Fitur Utama

### 👤 Pelanggan

- Login & Register
- Login menggunakan Google
- Melihat katalog ternak
- Melihat katalog produk
- Detail produk
- Pencarian produk
- Keranjang belanja
- Checkout
- Pembayaran online menggunakan Midtrans
- Riwayat pesanan
- Melihat status pesanan
- Menghubungi admin melalui WhatsApp

### 👨‍💼 Admin

- Login Admin
- Dashboard Admin
- Manajemen Produk
- Manajemen Kategori
- Manajemen Pesanan
- Manajemen Pelanggan
- Laporan Penjualan

---

# 📄 Pages

### 👤 Pelanggan

- Home
- Produk
- Detail Produk
- Keranjang
- Checkout
- Pesanan
- Tentang Kami
- Bantuan

### 🔧 Admin

- Dashboard
- Manajemen Produk
- Manajemen Kategori
- Manajemen Order
- Manajemen Pelanggan

---

# 🛠️ Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- Livewire Volt
- Tailwind CSS
- Filament
- Midtrans Payment Gateway
- Google OAuth
- RajaOngkir API
- Vite
- Composer
- Node.js & NPM

---

# ⚙️ Instalasi & Menjalankan Project

## Prasyarat

- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Node.js & NPM
- XAMPP / Laragon
- Database MySQL

---

## 1. Clone Repository

```bash
git clone https://github.com/nailasafynatul/Mandiri-Utama-Farm.git
cd Mandiri-Utama-Farm
```

---

## 2. Install Dependency PHP

```bash
composer install
```

---

## 3. Install Dependency JavaScript

```bash
npm install
```

---

## 4. Salin File Environment

Windows

```bash
copy .env.example .env
```

Linux / MacOS

```bash
cp .env.example .env
```

---

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

## 6. Konfigurasi Database

Buka file `.env` lalu sesuaikan konfigurasi berikut.

```env
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

### RajaOngkir

```env
RAJAONGKIR_API_KEY=your_rajaongkir_api_key
RAJAONGKIR_BASE_URL=https://komerce.id
```

### Midtrans

```env
MIDTRANS_SERVER_KEY=your_midtrans_server_key
MIDTRANS_CLIENT_KEY=your_midtrans_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_TUNNEL_URL=https://your-active-tunnel-url
```

### Google OAuth

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

---

## 7. Jalankan Migration & Seeder

```bash
php artisan migrate --seed
```

---

## 8. Storage Link

```bash
php artisan storage:link
```

---

## 9. Jalankan Frontend

```bash
npm run dev
```

---

## 10. Jalankan Laravel

```bash
php artisan serve
```

Website dapat diakses melalui

```
http://localhost:8000
```

---
