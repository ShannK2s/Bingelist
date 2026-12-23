<?php
// ===== Pencarian langsung =====
// Dipanggil JavaScript (script.js) setiap kali mengetik di kotak Cari.
// Mengembalikan potongan HTML: pengguna yang cocok + judul yang cocok.
require 'includes/fungsi.php';

// Kata kunci kosong -> tidak ada yang ditampilkan
$q = trim($_GET['q'] ?? '');
if ($q === '') exit;

// Cari pengguna (maks. 3) berdasarkan username atau nama lengkap
$orang = db_all('SELECT username, nama_lengkap, avatar FROM users WHERE username LIKE ? OR nama_lengkap LIKE ? LIMIT 3',
                'ss', "%$q%", "%$q%");

// Cari judul (maks. 6) berdasarkan judul, album, genre, atau kategori
$hasil = daftar_judul('(w.judul LIKE ? OR w.grup_series LIKE ? OR w.genre LIKE ? OR w.kategori LIKE ?)',
                      'jml DESC, w.id DESC LIMIT 6', 'ssss', ...array_fill(0, 4, "%$q%"));

// Tidak ada yang cocok sama sekali
if (!$hasil && !$orang) {
    echo '<div class="hasil-kosong">Tidak ada hasil untuk “' . e($q) . '”</div>';
    exit;
}

// Baris pengguna (klik -> buka profilnya)
foreach ($orang as $o): ?>
    <a class="hasil" href="profil.php?u=<?= urlencode($o['username']) ?>">
        <?= avatar($o, 40) ?>
        <div><b><?= e($o['nama_lengkap']) ?></b><small>@<?= e($o['username']) ?> · Pengguna</small></div>
    </a>
<?php endforeach;

// Baris judul (klik -> buka halaman detail)
foreach ($hasil as $r): ?>
    <a class="hasil" href="detail.php?id=<?= (int)$r['id'] ?>">
        <img src="<?= e(poster($r)) ?>" alt="">
        <div><b><?= e($r['judul']) ?></b><small><?= e(meta($r)) ?></small></div>
        <?php if ($r['jml'] > 0): ?><span class="skor-kecil">★ <?= e($r['skor']) ?></span><?php endif; ?>
    </a>
<?php endforeach;
