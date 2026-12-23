<?php
// ===== Fungsi bantu yang dipakai semua halaman =====
require_once __DIR__ . '/../config/koneksi.php';

// Pilihan status tontonan & poster cadangan kalau judul belum punya poster
const STATUS_LIST    = ['Mau Ditonton', 'Sedang Ditonton', 'Sudah Selesai'];
const POSTER_DEFAULT = 'assets/posters/stranger-things.jpg';

/* ---------- Umum ---------- */

// Amankan teks sebelum ditampilkan di HTML (mencegah XSS)
function e($s)            { return htmlspecialchars((string)$s, ENT_QUOTES); }

// Cek apakah pengunjung sudah login / berstatus admin
function is_logged_in()   { return isset($_SESSION['user_id']); }
function is_admin()       { return ($_SESSION['role'] ?? '') === 'admin'; }

// Tendang ke halaman login kalau belum login
function wajib_login()    { if (!is_logged_in()) { header('Location: login.php'); exit; } }

// Poster sebuah judul (pakai poster cadangan kalau kosong)
function poster($r)       { return !empty($r['poster_url']) ? $r['poster_url'] : POSTER_DEFAULT; }

// Teks info singkat di bawah judul: "Anime • Action • 2024"
function meta($r)         { return implode(' • ', array_filter([$r['kategori'] ?? '', $r['genre'] ?? '', $r['tahun_rilis'] ?? ''])); }

/* ---------- Database ---------- */

// SELECT -> kembalikan semua baris. Contoh: db_all('SELECT * FROM users WHERE id=?', 'i', $id)
function db_all($sql, $types = '', ...$params) {
    global $conn;
    $st = mysqli_prepare($conn, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    return mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
}

// INSERT / UPDATE / DELETE (tidak mengembalikan data)
function db_run($sql, $types = '', ...$params) {
    global $conn;
    $st = mysqli_prepare($conn, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
}

// Ambil daftar judul sekaligus rata-rata rating user (kolom tambahan: skor & jml)
function daftar_judul($where = '1', $order = 'w.id DESC', $types = '', ...$params) {
    return db_all("SELECT w.*, ROUND(AVG(r.rating), 1) AS skor, COUNT(r.id) AS jml
                   FROM watchlist w LEFT JOIN user_ratings r ON r.watchlist_id = w.id
                   WHERE $where GROUP BY w.id ORDER BY $order", $types, ...$params);
}

// Judul yang disimpan user yang sedang login: [id_judul => status]
// (hasilnya disimpan di variabel static supaya database hanya ditanya sekali)
function saved_map() {
    static $map = null;
    if ($map === null) {
        $map = [];
        if (is_logged_in()) {
            foreach (db_all('SELECT watchlist_id, status_user FROM user_watchlist WHERE username=?', 's', $_SESSION['username']) as $r) {
                $map[(int)$r['watchlist_id']] = $r['status_user'] ?: STATUS_LIST[0];
            }
        }
    }
    return $map;
}

// Daftar teman user yang sedang login: [username_teman => true]
function teman_map() {
    static $map = null;
    if ($map === null) {
        $map = [];
        if (is_logged_in()) {
            foreach (db_all('SELECT teman FROM user_teman WHERE username=?', 's', $_SESSION['username']) as $r) {
                $map[$r['teman']] = true;
            }
        }
    }
    return $map;
}

/* ---------- Tampilan ---------- */

// Pembuka <form> yang mengirim aksi ke aksi.php (rating, simpan, komentar, teman, dll).
// "back" menyimpan halaman asal supaya setelah diproses pengguna dikembalikan ke sana.
function form_aksi($act, $wid = 0, $attr = '') {
    echo '<form method="post" action="aksi.php" ' . $attr . '>'
       . '<input type="hidden" name="act" value="' . e($act) . '">'
       . '<input type="hidden" name="wid" value="' . (int)$wid . '">'
       . '<input type="hidden" name="back" value="' . e($_SERVER['REQUEST_URI']) . '">';
}

// Tombol "+ Tambah Teman" / "✓ Berteman" (tidak muncul untuk diri sendiri atau tamu)
function tombol_teman($username) {
    if (!is_logged_in() || $username === $_SESSION['username']) return;
    $sudah = isset(teman_map()[$username]);
    form_aksi($sudah ? 'hapus_teman' : 'tambah_teman', 0, 'style="display:inline"');
    echo '<input type="hidden" name="teman" value="' . e($username) . '">'
       . '<button class="btn btn-mini ' . ($sudah ? 'on' : 'btn-grad') . '">' . ($sudah ? '✓ Berteman' : '+ Tambah Teman') . '</button></form>';
}

// Foto profil, atau huruf depan username kalau belum punya foto
function avatar($u, $px = 40) {
    $style = "width:{$px}px;height:{$px}px;font-size:" . round($px / 2.4) . 'px';
    if (!empty($u['avatar'])) return '<img src="' . e($u['avatar']) . '" class="avatar" style="' . $style . '" alt="">';
    return '<span class="avatar" style="' . $style . '">' . e(strtoupper(substr($u['username'], 0, 1))) . '</span>';
}

// Upload gambar (poster / avatar). Hasilnya path file baru, atau $lama kalau gagal.
function simpan_gambar($field, $folder, $prefix, $lama = '') {
    $f = $_FILES[$field] ?? null;
    // Pastikan ada file, upload berhasil, dan isinya benar-benar gambar
    if (!$f || $f['error'] !== UPLOAD_ERR_OK || !@getimagesize($f['tmp_name'])) return $lama;
    // Hanya terima ekstensi gambar umum
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) return $lama;
    if (!is_dir($folder)) mkdir($folder, 0777, true);
    // Nama file dibuat unik dari waktu + angka acak
    $tujuan = "$folder/{$prefix}_" . time() . '_' . rand(100, 999) . ".$ext";
    return move_uploaded_file($f['tmp_name'], $tujuan) ? $tujuan : $lama;
}

// Kartu poster judul (dipakai di Home, Katalog, dan Profil).
// $badge = teks kecil opsional, misalnya status tontonan.
function kartu($r, $badge = '') {
    $id = (int)$r['id'];
    $tersimpan = isset(saved_map()[$id]);
    ?>
    <article class="kartu">
        <a href="detail.php?id=<?= $id ?>" class="kartu-img">
            <img src="<?= e(poster($r)) ?>" alt="<?= e($r['judul']) ?>" loading="lazy">
            <?php if ($r['jml'] > 0): ?><span class="skor">★ <?= e($r['skor']) ?></span><?php endif; ?>
        </a>
        <div class="kartu-info">
            <a href="detail.php?id=<?= $id ?>" class="kartu-judul"><?= e($r['judul']) ?></a>
            <small><?= e(meta($r)) ?></small>
            <?php if ($badge): ?><span class="badge"><?= e($badge) ?></span><?php endif; ?>
            <?php if (is_logged_in()): form_aksi($tersimpan ? 'hapus' : 'simpan', $id); ?>
                <button class="btn btn-mini <?= $tersimpan ? 'on' : '' ?>"><?= $tersimpan ? '✓ Di Watchlist' : '+ Watchlist' ?></button>
            </form><?php endif; ?>
        </div>
    </article>
    <?php
}
