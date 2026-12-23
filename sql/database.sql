CREATE DATABASE IF NOT EXISTS db_watchlist_rating;
USE db_watchlist_rating;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS watchlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    kategori ENUM('Movie', 'Series', 'K-Drama', 'Anime', 'Dokumenter') NOT NULL,
    tahun_rilis VARCHAR(10) DEFAULT '-',
    status ENUM('Plan to Watch', 'Watching', 'Completed') NOT NULL,
    episode_terakhir VARCHAR(30) DEFAULT '-',
    rating INT DEFAULT 0,
    ulasan TEXT,
    poster_url VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS user_ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    watchlist_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    ulasan TEXT,
    status_tonton ENUM('Plan to Watch', 'Watching', 'Completed') DEFAULT 'Watching',
    episode_terakhir VARCHAR(30) DEFAULT '-',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_user_watch (watchlist_id, user_id),
    FOREIGN KEY (watchlist_id) REFERENCES watchlist(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, nama_lengkap, role) VALUES
('melani', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Melani', 'admin'),
('kayla', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kayla Chintari', 'admin'),
('shandi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'M Shandi Suhermawan', 'admin'),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pengguna Umum', 'user');

INSERT INTO watchlist (admin_id, judul, kategori, tahun_rilis, status, episode_terakhir, rating, ulasan, poster_url) VALUES
(1, 'Attack on Titan: Final Season', 'Anime', '2023', 'Watching', 'Ep 8', 5, 'Alur cerita makin tegang dan animasinya memukau.', ''),
(1, 'Queen of Tears', 'K-Drama', '2024', 'Completed', 'Ep 16', 4, 'Drama romantis yang emosional dan penuh konflik.', ''),
(2, 'Interstellar', 'Movie', '2014', 'Plan to Watch', '-', 5, 'Karya fiksi ilmiah dengan skor musik dan visual luar biasa.', ''),
(3, 'Stranger Things', 'Series', '2022', 'Completed', 'Ep 9', 4, 'Misteri dan nuansa retro yang bikin ketagihan.', '');

INSERT INTO user_ratings (watchlist_id, user_id, rating, ulasan, status_tonton, episode_terakhir) VALUES
(1, 4, 5, 'Keren banget episode terbarunya, wajib lanjut nonton!', 'Watching', 'Ep 8'),
(2, 4, 4, 'Alurnya bikin baper, cocok buat maraton akhir pekan.', 'Completed', 'Ep 16');
