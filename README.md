# 🚗 CarWash Booking System

Sebuah sistem website booking cuci mobil modern dengan desain premium terinspirasi dari gaya Apple (iPhone 17 style). Dibangun menggunakan PHP Native, MySQL, dan Vanilla JavaScript.

![CarWash Hero](https://via.placeholder.com/800x400?text=CarWash+Booking+System)

## ✨ Fitur Utama

### 🎨 Frontend (Pengunjung & Member)
- **Desain Premium & Modern**: Tampilan bersih, minimalis, dengan smooth rounded corners dan glassmorphism.
- **Dark Mode Support**: Otomatis mendeteksi preferensi sistem dan fitur toggle manual.
- **Member Area**: Registrasi & Login pelanggan untuk menyimpan riwayat booking.
- **Booking Cepat**: Auto-fill data (Nama & No HP) bagi member yang login.
- **Riwayat Transaksi**: Dashboard khusus member untuk memantau status cucian.

### 🛠 Backend (Admin)
- **Panel Dashboard**: Statistik real-time, grafik pendapatan, dan manajemen order.
- **Fitur Pro**: Tombol WhatsApp & Cetak Struk Invoice.
- **Keamanan**: Login terenkripsi, proteksi SQL Injection & XSS.

## 🔧 Teknologi
- **Backend**: PHP 7.4+ / 8.x
- **Frontend**: HTML5, CSS3 (Variables, Flexbox), JavaScript (ES6+)
- **Database**: MySQL / MariaDB

## 🚀 Panduan Instalasi

### Persyaratan
- Web Server (Apache/Nginx)
- PHP
- MySQL
- Disarankan menggunakan **Laragon** atau **XAMPP**.

### Langkah-langkah

1.  **Clone / Download** folder proyek ini ke dalam direktori root web server Anda:
    - Laragon: `C:\laragon\www\CarWash`
    - XAMPP: `C:\xampp\htdocs\CarWash`

2.  **Buat Database**:
    - Buka phpMyAdmin (biasanya `http://localhost/phpmyadmin`).
    - Buat database baru bernama `carwash_booking`.
    - Import file `sql/database.sql` ke dalam database tersebut.

3.  **Konfigurasi Database** (Jika perlu):
    - Buka file `config/database.php`.
    - Sesuaikan settings jika password root Anda berbeda (Default kosong).

4.  **Jalankan Website**:
    - Buka browser dan akses: `http://localhost/CarWash` (XAMPP) atau `http://carwash.test` (Laragon jika auto-host aktif).

## 🔐 Login Admin

Untuk mengakses panel admin:
- **URL**: `http://localhost/CarWash/admin/login.php`
- **Username Default**: `admin`
- **Password Default**: `admin123`

> ⚠️ **Catatan Keamanan**: Segera ubah password admin di database untuk penggunaan produksi.

## 📂 Struktur Folder
```
/carwash-booking
│── index.php            # Halaman Utama
│── booking.php          # Halaman Form Booking
│── confirm.php          # Halaman Konfirmasi
│── admin/
│   ├── login.php        # Halaman Login Admin
│   ├── dashboard.php    # Panel Kelola Booking
│── assets/
│   ├── css/
│   │   └── style.css    # Stylesheet Utama (Dark/Light Mode)
│   ├── js/
│   │   └── script.js    # Logic JS (Toggle Theme, dll)
│── config/
│   └── database.php     # Koneksi Database
│── sql/
│   └── database.sql     # Skema Database
```

---
Dibuat dengan ❤️ untuk Portofolio - 2025.
