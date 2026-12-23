<?php
// ===== Halaman Profil =====
// Profil sendiri (profil.php) atau profil orang lain (profil.php?u=username).
require 'includes/fungsi.php';

// Tentukan profil siapa yang dibuka. Tanpa ?u= berarti profil sendiri (wajib login).
$u = trim($_GET['u'] ?? ($_SESSION['username'] ?? ''));
if ($u === '') wajib_login();

// Ambil data pengguna. Kalau tidak ditemukan, kembali ke Home.
$profil = db_all('SELECT id, nama_lengkap, username, role, bio, avatar FROM users WHERE username=?', 's', $u)[0] ?? null;
if (!$profil) { header('Location: index.php'); exit; }

// Apakah ini profil milik user yang sedang login?
$milik_sendiri = is_logged_in() && $_SESSION['username'] === $profil['username'];

// Judul di watchlist pengguna ini + status tontonannya
$list    = daftar_judul('w.id IN (SELECT watchlist_id FROM user_watchlist WHERE username=?)', 'w.id DESC', 's', $u);
$status  = array_column(db_all('SELECT watchlist_id, status_user FROM user_watchlist WHERE username=?', 's', $u), 'status_user', 'watchlist_id');
$selesai = count(array_filter($status, fn($s) => $s === 'Sudah Selesai'));

// Jumlah teman yang dimiliki pengguna ini
$jml_teman = db_all('SELECT COUNT(*) AS n FROM user_teman WHERE username=?', 's', $u)[0]['n'];

$judul_halaman = 'Profil @' . $profil['username'];
$menu = $milik_sendiri ? '' : 'teman';
require 'includes/header.php';
?>
<main class="wrap">
    <!-- Kartu profil: foto, nama, bio, statistik, dan tombol teman -->
    <div class="panel profil" style="margin-top:0">
        <?= avatar($profil, 96) ?>
        <div>
            <h1 style="font-size:26px"><?= e($profil['nama_lengkap']) ?></h1>
            <div class="meta">@<?= e($profil['username']) ?> · <?= e(strtoupper($profil['role'])) ?></div>
            <p class="sub" style="margin-top:6px"><?= e($profil['bio'] ?: 'Belum ada bio.') ?></p>
            <div class="stat" style="margin-top:14px">
                <div><b><?= count($list) ?></b><span>Di watchlist</span></div>
                <div><b><?= $selesai ?></b><span>Selesai ditonton</span></div>
                <div><b><?= $jml_teman ?></b><span>Teman</span></div>
            </div>
            <div class="baris" style="margin-top:16px">
                <?php tombol_teman($profil['username']); ?>
                <a class="btn btn-mini" href="teman.php">🔍 Cari teman lain</a>
            </div>
        </div>
    </div>

    <!-- Form edit profil (hanya muncul di profil sendiri) -->
    <?php if ($milik_sendiri): ?>
        <details class="panel">
            <summary>✎ Edit profil</summary>
            <?php form_aksi('profil', 0, 'enctype="multipart/form-data" class="form" style="margin-top:16px"'); ?>
                <label>Nama lengkap <input class="input" name="nama_lengkap" value="<?= e($profil['nama_lengkap']) ?>" required></label>
                <label>Bio <input class="input" name="bio" value="<?= e($profil['bio']) ?>" placeholder="Tulis bio singkat…"></label>
                <label>Foto profil (JPG / PNG / WEBP) <input class="input" type="file" name="avatar_file" accept="image/*"></label>
                <div><button class="btn btn-grad">Simpan Profil</button></div>
            </form>
        </details>
    <?php endif; ?>

    <!-- Daftar tontonan pengguna ini -->
    <div class="seksi-kepala" style="margin-top:32px"><h2>Watchlist @<?= e($profil['username']) ?></h2></div>
    <section class="grid">
        <?php if (!$list): ?><div class="kosong">Belum ada judul di watchlist.</div><?php endif; ?>
        <?php foreach ($list as $r) kartu($r, $status[$r['id']] ?? ''); ?>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
