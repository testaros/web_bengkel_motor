-- ============================================================
--  DATABASE : bengkel_motor (versi sederhana, 5 tabel)
--  Untuk    : Laragon (MySQL / MariaDB) + Laravel
--  Halaman  : Login (users), Pelanggan, Motor, Servis, Pembayaran
-- ============================================================

CREATE DATABASE IF NOT EXISTS bengkel_motor
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bengkel_motor;

-- Agar script bisa dijalankan ulang (HATI-HATI: menghapus semua data)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS servis;
DROP TABLE IF EXISTS motor;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;


-- ------------------------------------------------------------
-- 1. USERS  (login / authentication)
--    Login memakai name + password, jadi name harus unik.
-- ------------------------------------------------------------
CREATE TABLE users (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100)    NOT NULL,
  password    VARCHAR(255)    NOT NULL,
  created_at  TIMESTAMP       NULL DEFAULT NULL,
  updated_at  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY users_name_unique (name)
) ENGINE=InnoDB;


-- ------------------------------------------------------------
-- 2. PELANGGAN
-- ------------------------------------------------------------
CREATE TABLE pelanggan (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(100)    NOT NULL,
  no_hp       VARCHAR(20)     NOT NULL,
  alamat      TEXT            NULL,
  created_at  TIMESTAMP       NULL DEFAULT NULL,
  updated_at  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY pelanggan_no_hp_unique (no_hp)
) ENGINE=InnoDB;


-- ------------------------------------------------------------
-- 3. MOTOR  (1 pelanggan punya banyak motor)
-- ------------------------------------------------------------
CREATE TABLE motor (
  id            BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
  pelanggan_id  BIGINT UNSIGNED   NOT NULL,
  no_polisi     VARCHAR(15)       NOT NULL,
  merek         VARCHAR(50)       NOT NULL,
  tipe          VARCHAR(50)       NOT NULL,
  tahun         SMALLINT UNSIGNED NOT NULL,
  created_at    TIMESTAMP         NULL DEFAULT NULL,
  updated_at    TIMESTAMP         NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY motor_no_polisi_unique (no_polisi),
  CONSTRAINT motor_pelanggan_id_foreign
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ------------------------------------------------------------
-- 4. SERVIS  (transaksi servis: motor + user yang input)
--    biaya = total tagihan servis, diisi manual oleh kasir
-- ------------------------------------------------------------
CREATE TABLE servis (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  motor_id       BIGINT UNSIGNED NOT NULL,
  user_id        BIGINT UNSIGNED NOT NULL,
  tanggal_servis DATE            NOT NULL,
  keluhan        TEXT            NOT NULL,
  tindakan       TEXT            NULL,
  status         ENUM('menunggu','dikerjakan','selesai') NOT NULL DEFAULT 'menunggu',
  biaya          INT UNSIGNED    NOT NULL DEFAULT 0,
  created_at     TIMESTAMP       NULL DEFAULT NULL,
  updated_at     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT servis_motor_id_foreign
    FOREIGN KEY (motor_id) REFERENCES motor (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT servis_user_id_foreign
    FOREIGN KEY (user_id)  REFERENCES users (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ------------------------------------------------------------
-- 5. PEMBAYARAN  (1 servis punya 1 pembayaran)
-- ------------------------------------------------------------
CREATE TABLE pembayaran (
  id                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  servis_id          BIGINT UNSIGNED NOT NULL,
  tanggal_bayar      DATE            NOT NULL,
  jumlah_bayar       INT UNSIGNED    NOT NULL,
  metode_pembayaran  ENUM('tunai','transfer','qris') NOT NULL DEFAULT 'tunai',
  status             ENUM('belum_lunas','lunas')     NOT NULL DEFAULT 'lunas',
  created_at         TIMESTAMP       NULL DEFAULT NULL,
  updated_at         TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY pembayaran_servis_id_unique (servis_id),
  CONSTRAINT pembayaran_servis_id_foreign
    FOREIGN KEY (servis_id) REFERENCES servis (id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ============================================================
--  DATA CONTOH (seed)
--  users, servis, dan pembayaran tidak diisi di sini:
--  - users  : buat lewat halaman register / Seeder Laravel
--             (password harus di-hash dengan Hash::make)
--  - servis & pembayaran : buat lewat aplikasi untuk menguji CRUD
-- ============================================================

INSERT INTO pelanggan (nama, no_hp, alamat, created_at, updated_at) VALUES
  ('Budi Santoso',   '081234567801', 'Jl. Merdeka No. 12',  NOW(), NOW()),
  ('Siti Rahmawati', '081234567802', 'Jl. Melati No. 45',   NOW(), NOW()),
  ('Agus Pratama',   '081234567803', 'Jl. Mawar No. 8',     NOW(), NOW()),
  ('Dewi Lestari',   '081234567804', 'Jl. Anggrek No. 21',  NOW(), NOW());

INSERT INTO motor (pelanggan_id, no_polisi, merek, tipe, tahun, created_at, updated_at) VALUES
  (1, 'B 1234 ABC', 'Honda',  'Beat',        2019, NOW(), NOW()),
  (1, 'B 5678 XYZ', 'Yamaha', 'NMAX',        2021, NOW(), NOW()),
  (2, 'B 2345 DEF', 'Honda',  'Vario 125',   2020, NOW(), NOW()),
  (3, 'B 3456 GHI', 'Suzuki', 'Satria F150', 2018, NOW(), NOW()),
  (4, 'B 4567 JKL', 'Yamaha', 'Mio M3',      2022, NOW(), NOW());
