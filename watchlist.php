<?php
// ===== Katalog =====
// Menampilkan semua judul + filter kategori/genre, pencarian, album series, dan "Watchlist Saya".
require 'includes/fungsi.php';

// Mode tampilan: semua judul, atau hanya yang disimpan user (wajib login)
$view = ($_GET['view'] ?? '') === 'watchlist' ? 'watchlist' : 'all';
if ($view === 'watchlist') wajib_login();

// Parameter dari URL: kata kunci, kategori, dan nama album/grup series
$q    = trim($_GET['q'] ?? '');
$kat  = $_GET['kategori'] ?? 'Semua';
$grup = trim($_GET['grup'] ?? '');

// Tombol filter yang ditampilkan di atas katalog
$chip = ['Semua', 'Anime', 'K-Drama', 'Movie', 'Series', 'Action', 'Horror', 'Romance', 'Thriller'];

// Menyusun filter SQL satu per satu (hanya yang dipakai yang ditambahkan)
$where = ['1']; $types = ''; $params = [];

// Filter: hanya judul yang ada di watchlist user
if ($view === 'watchlist') {
    $where[] = 'w.id IN (SELECT watchlist_id FROM user_watchlist WHERE username=?)';
    $types .= 's'; $params[] = $_SESSION['username'];
}
// Filter: satu album series (mis. semua season Stranger Things)
if ($grup !== '') {
    $where[] = 'w.grup_series=?';
    $types .= 's'; $params[] = $grup;
}
// Filter: kata kunci pencarian
if ($q !== '') {
    $where[] = '(w.judul LIKE ? OR w.grup_series LIKE ? OR w.kategori LIKE ? OR w.genre LIKE ?)';
    $types .= 'ssss'; array_push($params, ...array_fill(0, 4, "%$q%"));
}
// Filter: kategori atau genre dari tombol chip
if ($kat !== 'Semua' && in_array($kat, $chip, true)) {
    $where[] = '(w.kategori LIKE ? OR w.genre LIKE ?)';
    $types .= 'ss'; array_push($params, "%$kat%", "%$kat%");
}

// Ambil datanya. Album diurutkan dari tahun terlama; selain itu dari yang terbaru.
$items = daftar_judul(implode(' AND ', $where), $grup !== '' ? 'w.tahun_rilis, w.id' : 'w.id DESC', $types, ...$params);

// Judul halaman menyesuaikan mode yang sedang dibuka
$judul_halaman = $grup !== '' ? "Album: $grup" : ($view === 'watchlist' ? 'Watchlist Saya' : ($kat !== 'Semua' ? $kat : 'Katalog'));
$menu = $view === 'watchlist' ? 'watchlist' : 'katalog';
require 'includes/header.php';
?>
<main class="wrap">
    <!-- Judul halaman + tombol aksi (Tambah Judul khusus admin) -->
    <div class="kepala-hal">
        <div>
            <h1><?= e($judul_halaman) ?></h1>
            <p class="sub"><?= count($items) ?> judul<?= $q !== '' ? ' untuk “' . e($q) . '”' : '' ?></p>
        </div>
        <div class="baris">
            <?php if ($grup !== ''): ?><a class="btn" href="watchlist.php">Semua Judul</a><?php endif; ?>
            <?php if (is_admin()): ?><a class="btn btn-grad" href="kelola_judul.php">+ Tambah Judul</a><?php endif; ?>
        </div>
    </div>

    <!-- Tombol filter kategori / genre -->
    <div class="chips">
        <?php foreach ($chip as $k): ?>
            <a class="chip <?= ($grup === '' && $kat === $k) ? 'aktif' : '' ?>"
               href="watchlist.php?<?= http_build_query(['view' => $view, 'kategori' => $k, 'q' => $q]) ?>"><?= e($k) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Kotak pencarian (nilai view/kategori/grup dibawa lewat input tersembunyi) -->
    <form class="cari-bar" method="get">
        <input type="hidden" name="view" value="<?= e($view) ?>">
        <input type="hidden" name="kategori" value="<?= e($kat) ?>">
        <?php if ($grup !== ''): ?><input type="hidden" name="grup" value="<?= e($grup) ?>"><?php endif; ?>
        <input class="input" name="q" value="<?= e($q) ?>" placeholder="Cari judul, genre, atau album…">
        <button class="btn btn-grad">Cari</button>
        <a class="btn" href="watchlist.php?view=<?= e($view) ?>">Reset</a>
    </form>

    <!-- Kumpulan kartu poster -->
    <section class="grid">
        <?php if (!$items): ?>
            <div class="kosong">
                <div style="font-size:42px">🎬</div>
                <?= $view === 'watchlist' ? 'Watchlist kamu masih kosong. Yuk tambah dari katalog!' : 'Tidak ada judul yang cocok.' ?>
            </div>
        <?php endif; ?>
        <?php foreach ($items as $r) kartu($r, saved_map()[(int)$r['id']] ?? ''); ?>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
