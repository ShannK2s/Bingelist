<?php
// ===== Template atas (dipakai semua halaman) =====
// Sebelum require file ini, isi dulu $judul_halaman dan $menu ('home' | 'katalog' | 'watchlist' | 'teman')
$judul_halaman = $judul_halaman ?? 'Home';
$menu = $menu ?? '';

// Memberi class "aktif" pada menu yang sedang dibuka
$aktif = fn($m) => $menu === $m ? 'aktif' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman) ?> · <?= e(APP_NAME) ?></title>
    <!-- Font Plus Jakarta Sans (kalau offline otomatis pakai font sistem) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- Bar atas: logo, menu, tombol cari, dan akun -->
<header class="topbar">
    <a href="index.php" class="brand"><span class="brand-icon">▶</span><?= e(APP_NAME) ?></a>

    <!-- Menu utama -->
    <nav class="menu">
        <a href="index.php" class="<?= $aktif('home') ?>">Home</a>
        <a href="watchlist.php" class="<?= $aktif('katalog') ?>">Katalog</a>
        <a href="watchlist.php?view=watchlist" class="<?= $aktif('watchlist') ?>">Watchlist Saya</a>
        <a href="teman.php" class="<?= $aktif('teman') ?>">Teman</a>
    </nav>

    <!-- Sisi kanan: tombol cari + profil/keluar (atau tombol Masuk kalau belum login) -->
    <div class="akun">
        <button type="button" id="btnCari" class="btn btn-mini">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <span>Cari</span>
        </button>
        <?php if (is_logged_in()): ?>
            <a href="profil.php" class="chip-user">@<?= e($_SESSION['username']) ?><?= is_admin() ? ' · admin' : '' ?></a>
            <a href="login.php?logout=1" class="btn btn-mini">Keluar</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-grad btn-mini">Masuk</a>
        <?php endif; ?>
    </div>
</header>

<!-- Jendela pencarian cepat (judul & pengguna). Hasil diisi oleh script.js lewat cari_live.php -->
<div class="modal" id="modalCari">
    <div class="modal-box">
        <form action="watchlist.php" method="get">
            <input class="input" id="inputCari" name="q" placeholder="Cari judul, genre, atau pengguna…" autocomplete="off">
            <button class="btn btn-grad">Cari</button>
            <button type="button" class="btn" id="tutupCari">Esc</button>
        </form>
        <div id="hasilCari"></div>
    </div>
</div>
