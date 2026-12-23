<?php
// ===== Halaman Masuk & Daftar =====
require 'includes/fungsi.php';

// ?logout=1 -> hapus sesi lalu ke Home. Kalau sudah login, tidak perlu di halaman ini.
if (isset($_GET['logout'])) { session_destroy(); header('Location: index.php'); exit; }
if (is_logged_in())         { header('Location: index.php'); exit; }

// $tab = tab yang tampil ('masuk' / 'daftar'), $error & $sukses = pesan untuk pengguna
$tab = 'masuk'; $error = ''; $sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (($_POST['act'] ?? '') === 'daftar') {
        // ----- Daftar akun baru -----
        $tab  = 'daftar';
        $nama = trim($_POST['nama_lengkap'] ?? '');
        if ($nama === '' || strlen($username) < 3 || preg_match('/\s/', $username) || strlen($password) < 6) {
            // Validasi isian
            $error = 'Isi semua kolom (username min. 3 huruf tanpa spasi, password min. 6 karakter).';
        } elseif (db_all('SELECT id FROM users WHERE username=?', 's', $username)) {
            // Username harus unik
            $error = 'Username sudah dipakai, coba yang lain.';
        } else {
            // Simpan akun; password disimpan dalam bentuk hash (tidak bisa dibaca)
            db_run("INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, 'user')",
                   'sss', $nama, $username, password_hash($password, PASSWORD_DEFAULT));
            $sukses = 'Akun berhasil dibuat! Silakan masuk.';
            $tab = 'masuk';
        }
    } else {
        // ----- Masuk -----
        $u = db_all('SELECT * FROM users WHERE username=?', 's', $username)[0] ?? null;
        if ($u && password_verify($password, $u['password'])) {
            // Cocok: simpan data login ke sesi
            session_regenerate_id(true);
            $_SESSION['user_id']      = (int)$u['id'];
            $_SESSION['username']     = $u['username'];
            $_SESSION['nama_lengkap'] = $u['nama_lengkap'];
            $_SESSION['role']         = $u['role'] ?: 'user';
            header('Location: index.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · <?= e(APP_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="auth">
    <div class="auth-card">
        <!-- Logo & slogan -->
        <a href="index.php" class="brand"><span class="brand-icon">▶</span><?= e(APP_NAME) ?></a>
        <p class="sub" style="margin-top:8px"><?= e(APP_TAGLINE) ?></p>

        <!-- Tombol tab Masuk / Daftar (diatur script.js) -->
        <div class="tabs">
            <button type="button" data-tab="masuk" class="<?= $tab === 'masuk' ? 'aktif' : '' ?>">Masuk</button>
            <button type="button" data-tab="daftar" class="<?= $tab === 'daftar' ? 'aktif' : '' ?>">Daftar</button>
        </div>

        <!-- Pesan error / sukses -->
        <?php if ($error): ?><div class="pesan err"><?= e($error) ?></div><?php endif; ?>
        <?php if ($sukses): ?><div class="pesan ok"><?= e($sukses) ?></div><?php endif; ?>

        <!-- Form Masuk -->
        <form method="post" id="form-masuk" class="form-auth <?= $tab === 'masuk' ? 'aktif' : '' ?>">
            <input class="input" name="username" placeholder="Username" required>
            <div class="pw">
                <input class="input" type="password" id="pwMasuk" name="password" placeholder="Password" required>
                <button type="button" data-lihat="pwMasuk">👁</button>
            </div>
            <button class="btn btn-grad">Masuk</button>
        </form>

        <!-- Form Daftar -->
        <form method="post" id="form-daftar" class="form-auth <?= $tab === 'daftar' ? 'aktif' : '' ?>">
            <input type="hidden" name="act" value="daftar">
            <input class="input" name="nama_lengkap" placeholder="Nama lengkap" required>
            <input class="input" name="username" placeholder="Username (min. 3 karakter, tanpa spasi)" required>
            <div class="pw">
                <input class="input" type="password" id="pwDaftar" name="password" placeholder="Password (min. 6 karakter)" required>
                <button type="button" data-lihat="pwDaftar">👁</button>
            </div>
            <button class="btn btn-grad">Buat Akun</button>
        </form>

        <a href="index.php" class="lihat" style="display:block;text-align:center;margin-top:18px">← Kembali ke Home</a>
    </div>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
