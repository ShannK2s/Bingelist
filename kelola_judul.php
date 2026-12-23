<?php
// ===== Kelola Judul (khusus admin) =====
// Tambah judul baru, edit judul yang ada, atau hapus judul.
require 'includes/fungsi.php';

// Selain admin dilarang masuk
if (!is_admin()) { header('Location: login.php'); exit; }

// Pilihan kategori (boleh pilih maksimal 2) & genre di formulir
const KATEGORI = ['Anime', 'K-Drama', 'Movie', 'Series', 'Dokumenter', 'Horror', 'Comedy', 'Romance'];
const GENRE    = ['Action', 'Adventure', 'Comedy', 'Drama', 'Fantasy', 'Horror', 'Mystery', 'Romance', 'Sci-Fi', 'Slice of Life', 'Thriller'];

// Kalau ada ?id=... berarti mode edit; kalau tidak, mode tambah baru
$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$item = $id ? (db_all('SELECT * FROM watchlist WHERE id=?', 'i', $id)[0] ?? null) : null;

// Kategori yang sudah tersimpan, mis. "Anime, Movie" -> ['Anime', 'Movie']
$kategori_lama = array_filter(array_map('trim', explode(',', $item['kategori'] ?? '')));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ----- Hapus judul beserta data terkait (watchlist user, rating, komentar) -----
    if (($_POST['act'] ?? '') === 'hapus' && $item) {
        foreach (['user_watchlist', 'user_ratings', 'user_comments'] as $tabel) {
            db_run("DELETE FROM $tabel WHERE watchlist_id=?", 'i', $id);
        }
        db_run('DELETE FROM watchlist WHERE id=?', 'i', $id);
        header('Location: watchlist.php');
        exit;
    }

    // ----- Simpan (tambah / edit) -----
    $judul = trim($_POST['judul'] ?? '');
    if ($judul !== '') {
        $grup   = trim($_POST['grup_series'] ?? '');
        $genre  = trim($_POST['genre'] ?? '');
        $tahun  = trim($_POST['tahun_rilis'] ?? '');
        $ulasan = trim($_POST['ulasan'] ?? '');

        // Kategori: ambil yang dicentang (hanya yang ada di daftar), maksimal 2, digabung dengan koma
        $dipilih  = array_intersect((array)($_POST['kategori'] ?? []), array_merge(KATEGORI, $kategori_lama));
        $kategori = implode(', ', array_slice(array_values($dipilih), 0, 2)) ?: 'Movie';

        // Kolom kategori harus bisa menampung 2 nilai. Kalau masih bertipe ENUM, ubah jadi VARCHAR (sekali saja)
        $kolom = mysqli_fetch_assoc(mysqli_query($conn, "SHOW COLUMNS FROM watchlist LIKE 'kategori'"));
        if (stripos($kolom['Type'] ?? '', 'enum') === 0) {
            mysqli_query($conn, "ALTER TABLE watchlist MODIFY kategori VARCHAR(100) NOT NULL DEFAULT 'Movie'");
        }

        // Upload poster (kalau tidak ada file baru, poster lama dipertahankan)
        $poster = simpan_gambar('poster_file', 'assets/posters', 'poster', $item['poster_url'] ?? '');

        if ($item) {
            // Edit: perbarui baris yang ada
            db_run('UPDATE watchlist SET judul=?, grup_series=?, kategori=?, genre=?, tahun_rilis=?, ulasan=?, poster_url=? WHERE id=?',
                   'sssssssi', $judul, $grup, $kategori, $genre, $tahun, $ulasan, $poster, $id);
            header("Location: detail.php?id=$id");
        } else {
            // Tambah: buat baris baru atas nama admin yang sedang login
            db_run("INSERT INTO watchlist (admin_id, judul, grup_series, kategori, genre, tahun_rilis, status, rating, ulasan, poster_url)
                    VALUES (?, ?, ?, ?, ?, ?, 'Plan to Watch', 0, ?, ?)",
                   'isssssss', $_SESSION['user_id'], $judul, $grup, $kategori, $genre, $tahun, $ulasan, $poster);
            header('Location: watchlist.php');
        }
        exit;
    }
}

// Daftar pilihan untuk dropdown (nilai lama yang tidak ada di daftar tetap ditampilkan)
$genre_opsi    = array_unique(array_merge(GENRE, array_filter([$item['genre'] ?? ''])));
$kategori_opsi = array_unique(array_merge(KATEGORI, $kategori_lama));

$judul_halaman = $item ? 'Edit Judul' : 'Tambah Judul';
$menu = 'katalog';
require 'includes/header.php';
?>
<main class="wrap" style="max-width:720px">
    <a class="lihat" href="watchlist.php">← Kembali ke katalog</a>
    <h1 style="margin:10px 0 20px"><?= e($judul_halaman) ?></h1>

    <!-- Formulir tambah / edit judul -->
    <form method="post" enctype="multipart/form-data" class="form panel" style="margin-top:0">
        <?php if ($item): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

        <label>Judul (boleh per season, mis. “Stranger Things S1”)
            <input class="input" name="judul" value="<?= e($item['judul'] ?? '') ?>" required></label>
        <label>Grup series (isi sama untuk S1, S2, S3 — kosongkan kalau film tunggal)
            <input class="input" name="grup_series" value="<?= e($item['grup_series'] ?? '') ?>" placeholder="Contoh: Stranger Things"></label>

        <!-- Kategori: klik untuk memilih, maksimal 2 (dibatasi script.js) -->
        <div>
            <div class="label-kecil">Kategori (pilih maksimal 2)</div>
            <div class="chips" style="margin:8px 0 0">
                <?php foreach ($kategori_opsi as $k): ?>
                    <label class="pil"><input type="checkbox" name="kategori[]" value="<?= e($k) ?>" <?= in_array($k, $kategori_lama, true) ? 'checked' : '' ?>><span><?= e($k) ?></span></label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Genre & tahun rilis -->
        <div class="dua">
            <label>Genre
                <select class="input" name="genre">
                    <?php foreach ($genre_opsi as $g): ?><option <?= ($item['genre'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option><?php endforeach; ?>
                </select></label>
            <label>Tahun rilis
                <input class="input" name="tahun_rilis" value="<?= e($item['tahun_rilis'] ?? date('Y')) ?>"></label>
        </div>

        <label>Ulasan / sinopsis
            <textarea class="input" name="ulasan" rows="6"><?= e($item['ulasan'] ?? '') ?></textarea></label>
        <label>Poster (JPG / PNG / WEBP)
            <input class="input" type="file" name="poster_file" accept="image/*"></label>
        <?php if (!empty($item['poster_url'])): ?><img src="<?= e($item['poster_url']) ?>" alt="" style="width:100px;border-radius:12px"><?php endif; ?>

        <div class="baris">
            <button class="btn btn-grad"><?= $item ? 'Simpan Perubahan' : 'Simpan Judul' ?></button>
            <a class="btn" href="watchlist.php">Batal</a>
        </div>
    </form>

    <!-- Tombol hapus (hanya di mode edit; ada konfirmasi dari script.js) -->
    <?php if ($item): ?>
        <form method="post" data-konfirm="Hapus judul ini beserta rating dan komentarnya?" style="margin-top:16px">
            <input type="hidden" name="act" value="hapus"><input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn btn-bahaya">🗑 Hapus Judul Ini</button>
        </form>
    <?php endif; ?>
</main>
<?php require 'includes/footer.php'; ?>
