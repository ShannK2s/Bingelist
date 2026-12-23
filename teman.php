<?php
// ===== Halaman Teman =====
// Cari pengguna lain, lihat profilnya, dan tambahkan jadi teman.
require 'includes/fungsi.php';

// Kata kunci pencarian & tab yang dipilih ("semua" = semua pengguna, "teman" = teman saya)
$q   = trim($_GET['q'] ?? '');
$tab = ($_GET['tab'] ?? '') === 'teman' ? 'teman' : 'semua';
if ($tab === 'teman') wajib_login();

// Menyusun filter: cocokkan username / nama lengkap, dan (kalau tab Teman Saya) batasi ke teman saja
$where = '1'; $types = ''; $params = [];
if ($q !== '') {
    $where .= ' AND (u.username LIKE ? OR u.nama_lengkap LIKE ?)';
    $types .= 'ss'; array_push($params, "%$q%", "%$q%");
}
if ($tab === 'teman') {
    $where .= ' AND u.username IN (SELECT teman FROM user_teman WHERE username=?)';
    $types .= 's'; $params[] = $_SESSION['username'];
}

// Ambil pengguna beserta jumlah judul di watchlist mereka (yang paling aktif tampil duluan)
$orang = db_all("SELECT u.username, u.nama_lengkap, u.bio, u.avatar, u.role,
                        (SELECT COUNT(*) FROM user_watchlist w WHERE w.username = u.username) AS jml_list
                 FROM users u WHERE $where ORDER BY jml_list DESC, u.id DESC LIMIT 60", $types, ...$params);

$judul_halaman = 'Teman';
$menu = 'teman';
require 'includes/header.php';
?>
<main class="wrap">
    <!-- Judul halaman -->
    <div class="kepala-hal">
        <div>
            <h1>Cari Teman</h1>
            <p class="sub">Temukan pengguna lain, intip watchlist mereka, lalu tambahkan jadi teman.</p>
        </div>
    </div>

    <!-- Tab: semua pengguna / teman saya -->
    <div class="chips">
        <a class="chip <?= $tab === 'semua' ? 'aktif' : '' ?>" href="teman.php?q=<?= urlencode($q) ?>">Semua Pengguna</a>
        <a class="chip <?= $tab === 'teman' ? 'aktif' : '' ?>" href="teman.php?tab=teman&q=<?= urlencode($q) ?>">Teman Saya (<?= count(teman_map()) ?>)</a>
    </div>

    <!-- Kotak pencarian pengguna -->
    <form class="cari-bar" method="get">
        <input type="hidden" name="tab" value="<?= e($tab) ?>">
        <input class="input" name="q" value="<?= e($q) ?>" placeholder="Cari username atau nama…">
        <button class="btn btn-grad">Cari</button>
        <a class="btn" href="teman.php?tab=<?= e($tab) ?>">Reset</a>
    </form>

    <!-- Kartu pengguna: foto, nama, bio, jumlah watchlist, tombol Lihat Profil & Teman -->
    <section class="grid-user">
        <?php if (!$orang): ?>
            <div class="kosong">
                <div style="font-size:42px">👥</div>
                <?= $tab === 'teman' ? 'Kamu belum punya teman. Cari dan tambahkan dulu, yuk!' : 'Pengguna tidak ditemukan.' ?>
            </div>
        <?php endif; ?>

        <?php foreach ($orang as $o): ?>
            <article class="user-kartu">
                <a href="profil.php?u=<?= urlencode($o['username']) ?>"><?= avatar($o, 56) ?></a>
                <div class="user-info">
                    <a href="profil.php?u=<?= urlencode($o['username']) ?>"><b><?= e($o['nama_lengkap']) ?></b></a>
                    <small class="sub">@<?= e($o['username']) ?> · <?= (int)$o['jml_list'] ?> judul</small>
                    <p><?= e($o['bio'] ?: 'Belum ada bio.') ?></p>
                    <div class="baris">
                        <a class="btn btn-mini" href="profil.php?u=<?= urlencode($o['username']) ?>">Lihat Profil</a>
                        <?php tombol_teman($o['username']); ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
