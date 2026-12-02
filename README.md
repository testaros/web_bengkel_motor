<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Web Bengkel Motor

Aplikasi web sederhana untuk mengelola data bengkel sepeda motor: pelanggan, motor, servis, dan pembayaran. Dibuat sebagai tugas menggunakan framework Laravel.

## Fitur

- **Autentikasi**: registrasi, login, dan logout untuk kasir/admin bengkel.
- **Pelanggan**: tambah, lihat, ubah, hapus data pelanggan (nama, no. HP, alamat).
- **Motor**: kelola data motor milik pelanggan (no. polisi, merek, tipe, tahun).
- **Servis**: catat servis motor (tanggal, keluhan, tindakan, biaya) dengan status `menunggu`, `dikerjakan`, atau `selesai`. Setiap servis tercatat atas nama user yang membuatnya.
- **Pembayaran**: catat pembayaran servis dengan metode `tunai`, `transfer`, atau `qris`. Status pembayaran dihitung otomatis dari jumlah yang dibayar.

Semua halaman data hanya bisa diakses setelah login.

## Teknologi

| Komponen | Versi / Keterangan |
|----------|--------------------|
| PHP | 8.3 atau lebih baru |
| Laravel | 13 |
| Database | MySQL 8 |
| Tampilan | Blade + Bootstrap 5.3 (CDN) |
| Server lokal | Laragon |

## Struktur Database

Database: `bengkel_motor`

```
users ──< servis >── motor >── pelanggan
             │
             └── pembayaran (1 servis : 1 pembayaran)
```

| Tabel | Kolom utama |
|-------|-------------|
| `users` | id, name, password |
| `pelanggan` | id, nama, no_hp, alamat |
| `motor` | id, pelanggan_id, no_polisi, merek, tipe, tahun |
| `servis` | id, motor_id, user_id, tanggal_servis, keluhan, tindakan, status, biaya |
| `pembayaran` | id, servis_id, tanggal_bayar, jumlah_bayar, metode_pembayaran, status |

Relasi:
- Satu pelanggan memiliki banyak motor.
- Satu motor memiliki banyak servis.
- Satu user (kasir) mencatat banyak servis.
- Satu servis memiliki satu pembayaran.

## Cara Menjalankan (Laragon)

### 1. Persiapan
- Pasang [Laragon](https://laragon.org) dan pastikan PHP yang dipakai versi 8.3 atau lebih baru (cek dengan `php -v`).
- Klik **Start All** agar MySQL menyala.

### 2. Ambil project
Taruh folder project di `C:\laragon\www\`, lalu buka terminal Laragon:

```bash
cd C:\laragon\www\web_bengkel_motor
```

### 3. Pasang dependensi

```bash
composer install
```

### 4. Atur environment
Pastikan file `.env` berisi pengaturan database(jika belum ada, salin dari `.env.example` lalu jalankan `php artisan key:generate`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bengkel_motor
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Siapkan database
Buat database `bengkel_motor` di HeidiSQL, lalu import file `bengkel_motor.sql`.

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka **http://localhost:8000** di browser. Anda akan diarahkan ke halaman login. Jika belum punya akun, buka `/register`.

## Daftar Route

| URL | Keterangan |
|-----|------------|
| `/login`, `/register` | Masuk dan daftar (hanya untuk yang belum login) |
| `/pelanggan` | CRUD pelanggan |
| `/motor` | CRUD motor |
| `/servis` | CRUD servis (halaman utama setelah login) |
| `/pembayaran` | CRUD pembayaran |

## Struktur Folder Penting

```
app/
├── Http/Controllers/   AuthController, PelangganController, MotorController,
│                       ServisController, PembayaranController
└── Models/             User, Pelanggan, Motor, Servis, Pembayaran
resources/views/        auth/, pelanggan/, motor/, servis/, pembayaran/, layouts/
routes/web.php          Definisi route aplikasi
database/migrations/    Migration tabel
```

## Pembuat

- Nama: - Rifqi Andana
        - Dimas Munawar Sofyan
- NIM:  - 10124073
        - 10124076
- Kelas : IF-2
- Matkul : Penerapan Teknologi Internet
