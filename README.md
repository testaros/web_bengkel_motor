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

## Cara Menjalankan Aplikasi (Laragon)

### 1. Persiapan
- Pasang [Laragon](https://laragon.org) dan pastikan PHP yang dipakai versi 8.3 atau lebih baru (cek dengan `php -v`).
- Klik **Start All** agar MySQL menyala.

### 2. Ambil project
Clone repository ke folder `C:\laragon\www\`, lalu buka Terminal Laragon:

```bash
cd C:\laragon\www
git clone https://github.com/testaros/web_bengkel_motor.git
cd web_bengkel_motor
```

### 3. Pasang dependensi

```bash
composer install
```

### 4. Atur environment
Salin file contoh environment lalu buat application key:

```bash
copy .env.example .env
php artisan key:generate
```

Buka file `.env` dan pastikan pengaturan database berikut (file `.env` hanya ada di komputer lokal dan tidak diunggah ke GitHub):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bengkel_motor
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
```

### 5. Siapkan database
Buat database kosong bernama `bengkel_motor` di HeidiSQL atau phpMyAdmin, lalu jalankan migration dan seeder:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

Perintah ini membuat tabel `users`, `sessions`, `pelanggan`, `motor`, `servis`, `pembayaran`, serta akun pengguna awal dari seeder. `migrate:fresh` menghapus semua tabel yang ada sebelum membuatnya ulang, jadi gunakan pada database kosong atau saat data lama tidak diperlukan.

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka **http://localhost:8000** di browser. Anda akan diarahkan ke halaman registrasi. Buat akun baru di `/register` atau masuk lewat `/login`.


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
