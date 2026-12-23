<?php
// ===== Koneksi database & pengaturan umum =====

// Wajib paling atas supaya data login ($_SESSION) bisa dipakai di semua halaman
session_start();

// Nama & slogan web. Ganti di sini, semua halaman ikut berubah
define('APP_NAME', 'BingeList');
define('APP_TAGLINE', 'Simpan, rating, dan lacak semua tontonanmu.');

// Sambung ke MySQL (sesuaikan host, user, password, dan nama database kalau berbeda)
$conn = mysqli_connect('localhost', 'root', '', 'db_watchlist_rating')
    or die('Koneksi database gagal: ' . mysqli_connect_error());

// Pakai utf8mb4 supaya emoji dan huruf khusus tidak rusak
mysqli_set_charset($conn, 'utf8mb4');

// Tabel teman dibuat otomatis kalau belum ada, jadi tidak perlu import SQL lagi
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_teman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    teman VARCHAR(50) NOT NULL,
    UNIQUE KEY uq_teman (username, teman)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
