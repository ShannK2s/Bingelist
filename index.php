<?php
// ===== Halaman Home =====
require 'includes/fungsi.php';

// Data yang ditampilkan: 6 judul terpopuler (paling banyak dirating) & 6 judul terbaru
$populer = daftar_judul('1', 'jml DESC, w.id DESC LIMIT 6');
$terbaru = daftar_judul('1', 'w.id DESC LIMIT 6');

// Judul paling baru dijadikan banner besar (hero)
$hero = $terbaru[0] ?? null;

// Angka statistik untuk banner: jumlah judul, rating, dan pengguna
$stat = db_all('SELECT (SELECT COUNT(*) FROM watchlist) AS judul,
                       (SELECT COUNT(*) FROM users) AS pengguna,
                       (SELECT COUNT(*) FROM user_ratings) AS rating')[0];

// Daftar aplikasi streaming.
// Format: [nama, nama file logo, link, warna latar, warna tulisan, tulisan ikon, ukuran huruf]
// Mau pakai logo asli? Taruh file di assets/providers/ dengan nama sesuai kolom ke-2 (mis. netflix.png)
$provider = [
    ['Netflix',     'netflix',     'https://www.netflix.com',     '#000000', '#e50914', 'N',       '56px'],
    ['Prime Video', 'prime',       'https://www.primevideo.com',  '#00a8e1', '#ffffff', 'prime',   '28px'],
    ['Disney+',     'disney',      'https://www.disneyplus.com',  '#0b1e6b', '#ffffff', 'Disney+', '21px'],
    ['Apple TV+',   'appletv',     'https://tv.apple.com',        '#000000', '#ffffff', 'tv+',     '36px'],
    ['Hulu',        'hulu',        'https://www.hulu.com',        '#1ce783', '#0b0c0f', 'hulu',    '32px'],
    ['Max',         'max',         'https://www.max.com',         '#5822b4', '#ffffff', 'max',     '36px'],
    ['Crunchyroll', 'crunchyroll', 'https://www.crunchyroll.com', '#f47521', '#ffffff', 'CR',      '36px'],
];

$judul_halaman = 'Home';
$menu = 'home';
require 'includes/header.php';
?>

<!-- Banner utama: judul terbaru + statistik -->
<?php if ($hero): ?>
<section class="hero">
    <img class="hero-bg" src="<?= e(poster($hero)) ?>" alt="">
    <div class="hero-isi">
        <div>
            <span class="label">✨ Terbaru di <?= e(APP_NAME) ?></span>
            <h1><?= e($hero['judul']) ?></h1>
            <div class="meta"><?= e(meta($hero)) ?></div>
            <p><?= e($hero['ulasan'] ?: 'Simpan ke watchlist, beri rating, dan ngobrol di kolom komentar.') ?></p>
            <div class="baris">
                <a class="btn btn-grad" href="detail.php?id=<?= (int)$hero['id'] ?>">Lihat Detail</a>
                <a class="btn" href="watchlist.php">Jelajahi Katalog</a>
            </div>
            <div class="stat">
                <div><b><?= $stat['judul'] ?></b><span>Judul</span></div>
                <div><b><?= $stat['rating'] ?></b><span>Rating</span></div>
                <div><b><?= $stat['pengguna'] ?></b><span>Pengguna</span></div>
            </div>
        </div>
        <img class="hero-poster" src="<?= e(poster($hero)) ?>" alt="<?= e($hero['judul']) ?>">
    </div>
</section>
<?php endif; ?>

<main class="wrap">
    <!-- Deretan ikon aplikasi streaming (klik -> buka situsnya di tab baru) -->
    <section>
        <div class="seksi-kepala">
            <h2>Tonton di mana?</h2>
            <button class="btn btn-mini" data-geser="provBaris">Geser ›</button>
        </div>
        <div class="prov-baris" id="provBaris">
            <?php foreach ($provider as [$nama, $slug, $link, $bg, $fg, $teks, $ukuran]):
                // Kalau ada file logo di assets/providers/, pakai itu. Kalau tidak, pakai tulisan.
                $logo = glob("assets/providers/$slug.*")[0] ?? ''; ?>
                <a class="prov" href="<?= e($link) ?>" target="_blank" rel="noopener"
                   style="--bg:<?= e($bg) ?>;--fg:<?= e($fg) ?>;--fs:<?= e($ukuran) ?>">
                    <span class="prov-ikon">
                        <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="<?= e($nama) ?>">
                        <?php else: ?><b><?= e($teks) ?></b><?php endif; ?>
                    </span>
                    <?= e($nama) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Judul terpopuler -->
    <section class="seksi">
        <div class="seksi-kepala"><h2>🔥 Lagi Populer</h2><a class="lihat" href="watchlist.php">Semua judul →</a></div>
        <div class="grid"><?php foreach ($populer as $r) kartu($r); ?></div>
    </section>

    <!-- Judul terbaru -->
    <section class="seksi">
        <div class="seksi-kepala"><h2>🆕 Baru Ditambahkan</h2><a class="lihat" href="watchlist.php">Lihat katalog →</a></div>
        <div class="grid"><?php foreach ($terbaru as $r) kartu($r); ?></div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>
