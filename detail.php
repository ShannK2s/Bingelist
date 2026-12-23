<?php
// ===== Halaman Detail Judul =====
// Menampilkan info judul, rating, status tontonan, album season, dan komentar.
require 'includes/fungsi.php';

// Ambil judul berdasarkan id di URL (detail.php?id=5). Kalau tidak ada, balik ke katalog.
$id   = (int)($_GET['id'] ?? 0);
$item = daftar_judul('w.id=?', 'w.id', 'i', $id)[0] ?? null;
if (!$item) { header('Location: watchlist.php'); exit; }

// Daftar season lain dalam album yang sama (kalau judul ini punya grup series)
$grup   = trim((string)$item['grup_series']);
$season = $grup !== '' ? db_all('SELECT id, judul, tahun_rilis FROM watchlist WHERE grup_series=? ORDER BY tahun_rilis, id', 's', $grup) : [];

// Status tontonan & rating milik user yang sedang login
$status      = saved_map()[$id] ?? null;
$rating_saya = 0;
if (is_logged_in()) {
    $rating_saya = (int)(db_all('SELECT rating FROM user_ratings WHERE user_id=? AND watchlist_id=?', 'ii', $_SESSION['user_id'], $id)[0]['rating'] ?? 0);
}

// Semua komentar judul ini beserta data pengirim & ratingnya
$komentar = db_all('SELECT c.*, u.nama_lengkap, u.avatar, r.rating
                    FROM user_comments c
                    LEFT JOIN users u ON u.username = c.username
                    LEFT JOIN user_ratings r ON r.user_id = u.id AND r.watchlist_id = c.watchlist_id
                    WHERE c.watchlist_id=? ORDER BY c.id DESC', 'i', $id);

$judul_halaman = $item['judul'];
$menu = 'katalog';
require 'includes/header.php';
?>
<main class="wrap">
    <a class="lihat" href="watchlist.php">← Kembali ke katalog</a>

    <div class="detail" style="margin-top:20px">
        <!-- Poster besar di kiri -->
        <img class="detail-poster" src="<?= e(poster($item)) ?>" alt="<?= e($item['judul']) ?>">

        <div>
            <!-- Judul, info singkat, dan rata-rata rating pengguna -->
            <h1><?= e($item['judul']) ?></h1>
            <div class="meta"><?= e(meta($item)) ?></div>

            <div class="skor-besar">
                <?php if ($item['jml'] > 0): ?>
                    <b>★ <?= e($item['skor']) ?></b><span>/10 · dari <?= (int)$item['jml'] ?> rating pengguna</span>
                <?php else: ?>
                    <span>Belum ada rating pengguna. Jadilah yang pertama!</span>
                <?php endif; ?>
            </div>

            <!-- Sinopsis -->
            <p class="sinopsis"><?= e($item['ulasan'] ?: 'Belum ada ulasan untuk judul ini.') ?></p>

            <!-- Tombol edit/hapus (hanya admin) -->
            <?php if (is_admin()): ?>
                <div class="baris" style="margin-top:16px"><a class="btn btn-mini" href="kelola_judul.php?id=<?= $id ?>">✎ Edit / Hapus judul</a></div>
            <?php endif; ?>

            <!-- Daftar season dalam satu album -->
            <?php if (count($season) > 1): ?>
                <div class="panel">
                    <h3>Album <?= e($grup) ?> · <?= count($season) ?> bagian</h3>
                    <div class="chips" style="margin:0">
                        <?php foreach ($season as $s): ?>
                            <a class="chip <?= (int)$s['id'] === $id ? 'aktif' : '' ?>" href="detail.php?id=<?= (int)$s['id'] ?>"><?= e($s['judul']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (is_logged_in()): ?>
                <!-- Rating 1-10: klik angka langsung tersimpan -->
                <div class="panel">
                    <h3>Rating kamu</h3>
                    <?php form_aksi('rating', $id, 'class="angka-baris"'); ?>
                        <?php for ($n = 1; $n <= 10; $n++): ?>
                            <button name="rating" value="<?= $n ?>" class="angka <?= $n === $rating_saya ? 'on' : '' ?>"><?= $n ?></button>
                        <?php endfor; ?>
                    </form>
                </div>
                <!-- Status tontonan: klik salah satu untuk menyimpan ke watchlist -->
                <div class="panel">
                    <h3>Status tontonan</h3>
                    <?php form_aksi('simpan', $id, 'class="baris"'); ?>
                        <?php foreach (STATUS_LIST as $s): ?>
                            <button name="status_user" value="<?= e($s) ?>" class="btn <?= $status === $s ? 'on' : '' ?>"><?= e($s) ?></button>
                        <?php endforeach; ?>
                    </form>
                    <?php if ($status): form_aksi('hapus', $id, 'style="margin-top:12px"'); ?>
                        <button class="btn btn-mini btn-bahaya">Hapus dari watchlist</button></form>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Pengunjung yang belum login diajak masuk -->
                <div class="panel">
                    <a class="btn btn-grad" href="login.php">Masuk untuk rating, komentar &amp; watchlist</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kolom komentar -->
    <section class="panel" style="margin-top:40px">
        <h3>Komentar (<?= count($komentar) ?>)</h3>

        <!-- Form tulis komentar (hanya yang sudah login) -->
        <?php if (is_logged_in()): form_aksi('komentar', $id, 'class="cari-bar"'); ?>
            <input class="input" name="komentar" placeholder="Tulis komentar sebagai @<?= e($_SESSION['username']) ?>…" required>
            <button class="btn btn-grad">Kirim</button>
        </form><?php endif; ?>

        <?php if (!$komentar): ?><p class="sub">Belum ada komentar.</p><?php endif; ?>

        <!-- Daftar komentar (klik nama/foto -> buka profil pengirim) -->
        <?php foreach ($komentar as $c): ?>
            <div class="komentar">
                <a href="profil.php?u=<?= urlencode($c['username']) ?>"><?= avatar($c, 40) ?></a>
                <div style="flex:1">
                    <a href="profil.php?u=<?= urlencode($c['username']) ?>"><b><?= e($c['nama_lengkap'] ?: $c['username']) ?></b></a>
                    <small class="sub">@<?= e($c['username']) ?> · <?= e(date('d M Y, H:i', strtotime($c['created_at']))) ?></small>
                    <?php if ($c['rating']): ?><span class="skor-kecil">★ <?= (int)$c['rating'] ?>/10</span><?php endif; ?>
                    <p><?= nl2br(e($c['komentar'])) ?></p>
                </div>
                <!-- Tombol hapus: pemilik komentar atau admin -->
                <?php if (is_logged_in() && (is_admin() || $_SESSION['username'] === $c['username'])):
                    form_aksi('hapus_komentar', $id); ?>
                    <input type="hidden" name="cid" value="<?= (int)$c['id'] ?>">
                    <button class="btn btn-mini btn-bahaya">Hapus</button>
                </form><?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
</main>
<?php require 'includes/footer.php'; ?>
