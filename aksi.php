<?php
// ===== Pusat aksi (proses form) =====
// Semua tombol POST (rating, watchlist, komentar, profil, teman) diproses di sini,
// lalu pengguna dikembalikan ke halaman asalnya.
require 'includes/fungsi.php';

// Harus login dan harus lewat POST (bukan dibuka langsung lewat alamat)
wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

// Data umum: jenis aksi, id judul, dan identitas user yang login
$act  = $_POST['act'] ?? '';
$wid  = (int)($_POST['wid'] ?? 0);
$user = $_SESSION['username'];
$uid  = (int)$_SESSION['user_id'];

// Halaman tujuan setelah selesai. Hanya boleh path di situs ini (bukan link ke situs lain).
$back = $_POST['back'] ?? '';
if (substr($back, 0, 1) !== '/' || str_starts_with($back, '//') || str_contains($back, '\\')) $back = 'index.php';

if ($act === 'simpan' && $wid > 0) {
    // Simpan judul ke watchlist (atau ubah statusnya kalau sudah ada)
    $status = in_array($_POST['status_user'] ?? '', STATUS_LIST, true) ? $_POST['status_user'] : STATUS_LIST[0];
    db_run('INSERT INTO user_watchlist (username, watchlist_id, status_user) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE status_user = VALUES(status_user)', 'sis', $user, $wid, $status);

} elseif ($act === 'hapus' && $wid > 0) {
    // Buang judul dari watchlist
    db_run('DELETE FROM user_watchlist WHERE username=? AND watchlist_id=?', 'si', $user, $wid);

} elseif ($act === 'rating' && $wid > 0) {
    // Beri rating 1-10 (kalau sudah pernah, nilainya diganti)
    $nilai = (int)($_POST['rating'] ?? 0);
    if ($nilai >= 1 && $nilai <= 10) {
        db_run('INSERT INTO user_ratings (user_id, watchlist_id, rating) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE rating = VALUES(rating)', 'iii', $uid, $wid, $nilai);
    }

} elseif ($act === 'komentar' && $wid > 0) {
    // Kirim komentar (yang kosong diabaikan)
    $isi = trim($_POST['komentar'] ?? '');
    if ($isi !== '') db_run('INSERT INTO user_comments (watchlist_id, username, komentar) VALUES (?, ?, ?)', 'iss', $wid, $user, $isi);

} elseif ($act === 'hapus_komentar') {
    // Admin boleh hapus komentar siapa saja; user biasa hanya komentarnya sendiri
    $cid = (int)($_POST['cid'] ?? 0);
    if (is_admin()) db_run('DELETE FROM user_comments WHERE id=?', 'i', $cid);
    else            db_run('DELETE FROM user_comments WHERE id=? AND username=?', 'is', $cid, $user);

} elseif ($act === 'tambah_teman' || $act === 'hapus_teman') {
    // Tambah / hapus teman (tidak bisa berteman dengan diri sendiri)
    $teman = trim($_POST['teman'] ?? '');
    if ($teman !== '' && $teman !== $user) {
        if ($act === 'hapus_teman') {
            db_run('DELETE FROM user_teman WHERE username=? AND teman=?', 'ss', $user, $teman);
        } elseif (db_all('SELECT id FROM users WHERE username=?', 's', $teman)) {
            // INSERT IGNORE: kalau sudah berteman, tidak error dan tidak dobel
            db_run('INSERT IGNORE INTO user_teman (username, teman) VALUES (?, ?)', 'ss', $user, $teman);
        }
    }

} elseif ($act === 'profil') {
    // Ubah nama, bio, dan foto profil
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $bio  = trim($_POST['bio'] ?? '');
    if ($nama !== '') {
        $lama   = db_all('SELECT avatar FROM users WHERE id=?', 'i', $uid)[0]['avatar'] ?? '';
        $avatar = simpan_gambar('avatar_file', 'assets/avatars', 'av_' . preg_replace('/\W/', '', $user), $lama);
        db_run('UPDATE users SET nama_lengkap=?, bio=?, avatar=? WHERE id=?', 'sssi', $nama, $bio, $avatar, $uid);
        $_SESSION['nama_lengkap'] = $nama;
    }
    $back = 'profil.php?u=' . urlencode($user);
}

// Kembali ke halaman asal
header("Location: $back");
exit;
