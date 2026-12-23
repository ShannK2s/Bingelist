-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 04:44 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_watchlist_rating`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT '',
  `bio` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `created_at`, `avatar`, `bio`) VALUES
(1, 'melani', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Melani', 'admin', '2026-12-03 17:00:41', '', ''),
(2, 'kayla', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kayla Chintari', 'admin', '2026-12-03 17:00:41', '', ''),
(3, 'shandi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Shannxyzz', 'admin', '2026-12-03 17:00:41', 'assets/avatars/av_shandi_1796339226.jpeg', 'Sekarang udah musim hujan, dijaga yah pasangannya, takutnya di payungin orang lain 😫😫😫'),
(5, 'shandiaja', '$2y$10$uXP4j7yk6rLlGXHGIhgfXeCZsMKhblkS6jyyD42czXOrfkjWXbayi', 'anothershann', 'user', '2026-12-03 18:21:58', 'assets/avatars/shandiaja_1796324782.jpeg', '\"aku ya aku dia ya dia jangan di bandingin aku yang keren ini, sama dia yang ga seberapa itu\"');

-- --------------------------------------------------------

--
-- Table structure for table `user_comments`
--

CREATE TABLE `user_comments` (
  `id` int(11) NOT NULL,
  `watchlist_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `komentar` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_ratings`
--

CREATE TABLE `user_ratings` (
  `id` int(11) NOT NULL,
  `watchlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `ulasan` text DEFAULT NULL,
  `status_tonton` enum('Plan to Watch','Watching','Completed') DEFAULT 'Watching',
  `episode_terakhir` varchar(30) DEFAULT '-',
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_ratings`
--

INSERT INTO `user_ratings` (`id`, `watchlist_id`, `user_id`, `rating`, `ulasan`, `status_tonton`, `episode_terakhir`, `updated_at`) VALUES
(3, 4, 5, 8, NULL, 'Watching', '-', '2026-12-03 19:02:17');

-- --------------------------------------------------------

--
-- Table structure for table `user_watchlist`
--

CREATE TABLE `user_watchlist` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `watchlist_id` int(11) DEFAULT NULL,
  `status_user` varchar(30) DEFAULT 'Mau Ditonton'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_watchlist`
--

INSERT INTO `user_watchlist` (`id`, `username`, `watchlist_id`, `status_user`) VALUES
(1, 'shandiaja', 4, 'Sudah Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `kategori` enum('Movie','Series','K-Drama','Anime','Dokumenter') NOT NULL,
  `tahun_rilis` varchar(10) DEFAULT '-',
  `status` enum('Plan to Watch','Watching','Completed') NOT NULL,
  `episode_terakhir` varchar(30) DEFAULT '-',
  `rating` int(11) DEFAULT 0,
  `ulasan` text DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT '',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `grup_series` varchar(150) DEFAULT '',
  `genre` varchar(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`id`, `admin_id`, `judul`, `kategori`, `tahun_rilis`, `status`, `episode_terakhir`, `rating`, `ulasan`, `poster_url`, `created_at`, `grup_series`, `genre`) VALUES
(1, 1, 'Attack on Titan (Shingeki No Kyojin)', 'Anime', '2013', 'Watching', 'Ep 8', 5, 'Berlatar di dunia tempat sisa-sisa umat manusia hidup terkurung di dalam tiga lapis tembok besar demi menghindari ancaman Titan, cerita berfokus pada Eren Yeager yang bersumpah memusnahkan seluruh Titan setelah kampung halamannya hancur. Seiring berjalannya cerita, konflik yang awalnya terlihat sederhana antara manusia melawan monster perlahan berubah menjadi drama perang, sejarah, dan ideologi yang jauh lebih kelam dan kompleks. Kualitas animasi pertarungan yang memukau, musik latar epik karya Hiroyuki Sawano, serta plot twist yang berlapis membuat Attack on Titan menjadi salah satu serial anime terbaik sepanjang masa.', 'assets/posters/poster_1796329736_244.jpg', '2026-12-03 17:00:41', 'Attack On Titan', 'Action'),
(2, 1, 'Queen of Tears', 'Movie', '2024', 'Completed', 'Ep 16', 4, 'Drama romantis yang emosional dan penuh konflik.', 'assets/posters/poster_1796329390_970.jpg', '2026-12-03 17:00:41', '', 'Drama'),
(3, 2, 'Interstellar', 'Movie', '2014', 'Plan to Watch', '-', 5, 'Berlatar di masa depan saat Bumi tidak lagi layak huni akibat krisis pangan dan badai debu, Interstellar mengikuti perjalanan Cooper (Matthew McConaughey), seorang mantan pilot NASA yang memimpin misi penjelajahan antargalaksi melewati lubang cacing demi mencari planet baru bagi umat manusia.   Keunggulan utama film ini terletak pada visualisasinya yang luar biasa realistis karena melibatkan fisikawan teoretis Kip Thorne dalam proses produksinya. Meski memuat banyak istilah fisika kuantum yang cukup berat, Christopher Nolan berhasil mengemasnya dalam alur yang memikat dengan inti cerita yang sangat manusiawi: pengorbanan dan cinta yang melampaui batas ruang dan waktu. Sangat direkomendasikan bagi pencinta film bertema luar angkasa maupun drama keluarga yang mendalam.', 'assets/posters/poster_1796328688_746.jpg', '2026-12-03 17:00:41', '', ''),
(4, 3, 'Stranger Things S1', 'Series', '2016', 'Completed', 'Ep 9', 8, 'Serial sci-fi horror tentang hilangnya seorang anak di kota kecil hawkins yanng membuka rahasia eksperimen pemerintah dan dunia paralel Upside Down.', '', '2026-12-03 17:00:41', 'Stranger Things S2,S3,S4,S5', ''),
(6, 3, 'All Of Us Are Dead', 'Series', '2022', '', '-', 0, 'All of Us Are Dead mengisahkan perjuangan sekelompok siswa SMA yang terjebak di dalam sekolah saat wabah virus zombi menyebar dengan cepat. Dengan ketegangan nonstop, adegan aksi yang brutal, serta drama persahabatan dan pengorbanan yang emosional, serial ini berhasil menghadirkan warna segar pada genre zombi.', 'assets/posters/poster_1796330101_300.jpg', '2026-12-03 20:35:01', '', 'Thriller'),
(7, 3, 'Train To Busan', 'Movie', '2016', '', '-', 0, 'Mengisahkan Seok-woo (Gong Yoo), seorang manajer dana yang sibuk dan kurang dekat dengan putrinya, Su-an, saat mereka menaiki kereta cepat dari Seoul menuju Busan tepat ketika wabah virus misterius mengubah manusia menjadi zombi yang agresif. Terjebak di dalam gerbong kereta yang melaju kencang, para penumpang harus berjuang melewati gerbong demi gerbong untuk bertahan hidup. Selain menghadirkan ritme aksi yang cepat dan menegangkan, Train to Busan juga menyoroti sifat egois manusia saat terdesak serta pengorbanan tulus demi melindungi orang-orang tercinta yang sukses menguras air mata di akhir cerita.', 'assets/posters/poster_1796330408_941.jpg', '2026-12-03 20:40:08', '', 'Thriller'),
(8, 3, '3726 MDPL', 'Movie', '2026', '', '-', 0, '3726 MDPL mengangkat kisah perjalanan cinta dan pendakian yang berpusat pada tokoh Rangga dan Andini, di mana angka 3726 merujuk pada ketinggian puncak Gunung Rinjani yang menjadi simbol impian sekaligus perjalanan emosional mereka. Melalui dinamika hubungan yang hangat, rasa kagum yang perlahan tumbuh, serta rintangan selama proses pendakian, film ini menghadirkan perpaduan drama romantis yang menyentuh dengan panorama alam Indonesia yang memukau.', 'assets/posters/poster_1796330544_371.jpg', '2026-12-03 20:42:24', '', 'Romance'),
(9, 3, 'Born To Tide', 'Movie', '2026', '', '-', 0, '', 'assets/posters/poster_1796330607_860.jpg', '2026-12-03 20:43:27', '', 'Action'),
(10, 3, 'Solo Leveling (Ore dake Level Up na Ken)', 'Anime', '2024', '', '-', 0, 'Solo Leveling mengikuti perjalanan Sung Jinwoo, seorang hunter terlemah yang tiba-tiba mendapatkan sistem misterius yang memungkinkannya menaikkan level kekuatannya tanpa batas. Dengan animasi pertarungan yang sangat mulus dan perkembangan karakter utama yang memuaskan, serial ini menawarkan tontonan aksi fantasi yang seru dan adiktif.', 'assets/posters/poster_1796330913_514.jpg', '2026-12-03 20:48:33', 'Solo Leveling', 'Action'),
(11, 3, 'Moving', 'Series', '2023', '', '-', 0, 'Moving mengisahkan tiga remaja SMA yang mewarisi kekuatan super rahasia dari orang tua mereka, sementara para orang tua berusaha keras melindungi anak-anaknya dari ancaman agen rahasia mematikan. Perpaduan aksi superhero yang brutal dan realistis dengan drama keluarga yang hangat membuat serial ini sangat memikat dan menyentuh.', 'assets/posters/poster_1796331153_532.jpg', '2026-12-03 20:52:33', '', 'Action'),
(12, 3, 'Squid Game 1', 'Series', '2021', '', '-', 0, 'Squid Game mengikuti ratusan orang yang terlilit utang dan mempertaruhkan nyawa dalam serangkaian permainan anak-anak mematikan demi hadiah uang miliaran won. Ketegangan psikologis yang intens serta kritik sosial tajam tentang keserakahan dan ketimpangan ekonomi menjadikan serial ini fenomena global yang sangat memikat.', 'assets/posters/poster_1796331587_876.jpg', '2026-12-03 20:59:47', 'Squid Game', 'Thriller'),
(13, 3, 'Squid Game 2', 'Series', '2024', '', '-', 0, 'Berpusat pada Seong Gi-hun (Lee Jung-jae), seorang pria yang terpuruk secara finansial, Squid Game mengundang 456 peserta dari berbagai latar belakang untuk berkompetisi dalam permainan tradisional masa kecil yang ternyata berujung kematian bagi yang kalah. Sepanjang tiga musimnya, cerita tidak hanya menyajikan ketegangan bertahan hidup dan pengkhianatan antarpeserta, tetapi juga perjuangan Gi-hun untuk membongkar dan menghentikan organisasi di balik permainan kejam tersebut. Visual yang ikonik, alur penuh kejutan, serta akting emosional para pemainnya membuat Squid Game menjadi salah satu serial survival thriller paling berpengaruh.', 'assets/posters/poster_1796331699_334.jpg', '2026-12-03 21:01:39', 'Squid Game', 'Thriller'),
(14, 3, 'Squid Game (Final Season)', 'Series', '2025', '', '-', 0, 'Daya tarik utama Squid Game terletak pada bagaimana permainan masa kecil yang tampak polos diubah menjadi ujian psikologis dan moral yang ekstrem bagi para pesertanya. Di balik aturan permainan yang kejam dan latar arena yang penuh warna kontras, serial ini menggali sisi terdalam sifat manusia—mulai dari empati, kesetiaan, hingga keputusasaan yang mendorong seseorang mengkhianati sesamanya. Perkembangan karakter Seong Gi-hun dari peserta yang naif menjadi sosok yang bertekad melawan sistem di balik permainan membuat alurnya terus terasa menegangkan dan bermakna hingga musim penutupnya.', 'assets/posters/poster_1796331776_142.jpg', '2026-12-03 21:02:56', 'Squid Game', 'Thriller'),
(15, 3, 'Weak Hero Class 1', 'Series', '2022', '', '-', 0, 'Weak Hero Class mengisahkan Yeon Si-eun (Park Ji-hoon), seorang siswa teladan yang bertubuh kecil dan terlihat lemah, namun mampu melawan kekerasan serta perundungan brutal di sekolah menggunakan kecerdasan, strategi, dan perhitungan fisika sederhana dari benda-benda di sekitarnya. Tidak sekadar menampilkan adegan perkelahian yang intens dan realistis, serial ini juga menggali ikatan persahabatan yang erat, trauma masa lalu, serta dampak kelam dari lingkaran kekerasan di kalangan remaja. Akting emosional Park Ji-hoon serta koreografi laga yang memukau membuat drama ini terasa sangat menegangkan sekaligus menyentuh dari awal hingga akhir.', 'assets/posters/poster_1796331894_822.jpg', '2026-12-03 21:04:54', 'Weak Hero Class', 'Thriller'),
(16, 3, 'Weak Hero Class 2', 'Series', '2025', '', '-', 0, 'Kekuatan utama Weak Hero Class terletak pada kontras antara pembawaan Yeon Si-eun yang tenang dan dingin dengan brutalnya lingkungan sekolah yang ia hadapi. Di musim pertama, penonton diajak menyaksikan bagaimana persahabatan tulus antara Si-eun, Ahn Su-ho, dan Oh Beom-seok perlahan retak akibat tekanan serta rasa iri hingga berujung tragedi, sementara musim keduanya memperluas konflik saat Si-eun pindah ke SMA Eunjang dan harus berhadapan dengan jaringan kekerasan yang jauh lebih besar. Perpaduan alur cerita yang emosional, akting para pemeran muda yang sangat meyakinkan, serta sinematografi bernuansa kelam menjadikan serial ini salah satu drama aksi sekolah paling berkesan.', 'assets/posters/poster_1796331940_623.jpg', '2026-12-03 21:05:40', 'Weak Hero Class', 'Thriller'),
(17, 3, 'Sweet Home 1', 'Series', '2022', '', '-', 0, 'Sweet Home Season 1 berpusat pada Cha Hyun-soo (Song Kang), seorang remaja penyendiri yang baru pindah ke apartemen tua Green Home tepat ketika wabah misterius mengubah manusia menjadi monster berdasarkan hasrat terpendam mereka. Terkurung di dalam gedung apartemen yang terisolasi dari dunia luar, para penghuni harus saling bekerja sama untuk bertahan hidup sekaligus menghadapi rasa curiga satu sama lain. Ketegangan klaustrofobik di ruang sempit, desain monster yang mengerikan, serta konflik moral saat Hyun-soo berjuang mengendalikan sisi setengah monsternya membuat musim pertama ini sangat mencekam dan emosional.', 'assets/posters/poster_1796332214_205.jpg', '2026-12-03 21:10:14', 'Sweet Home', 'Horror'),
(18, 3, 'Sweet Home 2', 'Series', '2023', '', '-', 0, 'Sweet Home Season 2 memperluas skala cerita keluar dari reruntuhan apartemen Green Home menuju dunia luar yang telah hancur akibat wabah monsterisasi. Para penyintas yang berhasil selamat kini dihadapkan pada ancaman baru yang tidak hanya datang dari para monster, tetapi juga dari eksperimen militer dan keserakahan sesama manusia di kamp pengungsian stadion. Musim kedua ini memperkenalkan banyak karakter baru serta menggali misteri evolusi manusia setengah monster (neohuman) dengan suasana yang jauh lebih kelam dan penuh intrik.', 'assets/posters/poster_1796332282_348.jpg', '2026-12-03 21:11:22', 'Sweet Home', 'Horror'),
(19, 3, 'Sweet Home 3', 'Series', '2024', '', '-', 0, 'Sebagai babak penutup, Sweet Home Season 3 menyatukan kembali seluruh benang merah konflik antara umat manusia, para monster, dan kemunculan spesies baru neohuman yang tidak memiliki emosi. Cerita berfokus pada perjuangan akhir Cha Hyun-soo untuk menyelamatkan rekan-rekannya serta mengembalikan sisi kemanusiaan yang hilang di tengah kekacauan. Dengan adegan pertarungan berskala besar, reuni karakter-karakter lama dari musim pertama, serta penyelesaian emosional bagi perjalanan panjang Hyun-soo, musim ketiga ini memberikan penutup yang dramatis bagi keseluruhan trilogi.', 'assets/posters/poster_1796332328_917.jpg', '2026-12-03 21:12:08', 'Sweet Home', 'Horror'),
(20, 3, 'Resident Playbook', 'K-Drama', '2025', '', '-', 0, 'Sebagai serial sempalan (spin-off) dari Hospital Playlist, Resident Playbook menyoroti kehidupan sehari-hari dan persahabatan para dokter residen tahun pertama di departemen Obstetri dan Ginekologi (Obgyn) cabang Jongno Rumah Sakit Yulje. Mengangkat realitas dunia medis yang penuh tekanan di tengah rendahnya angka kelahiran, serial ini menggambarkan secara hangat dan realistis berbagai kesalahan pemula, kelelahan fisik, hingga momen emosional saat menyambut kelahiran kehidupan baru. Perpaduan humor ringan, dinamika antarkarakter yang tulus, serta pesan penyembuhan khas semesta Hospital Playlist menjadikan drama ini tontonan yang menyentuh hati dan menghangatkan.', 'assets/posters/poster_1796332466_738.jpg', '2026-12-03 21:14:26', '', 'Romance'),
(21, 3, 'Demon Slayer: Kimetsu no Yaiba (Tanjiro Kamado, Unwavering Resolve Arc)', 'Anime', '2019', '', '-', 0, 'Kimetsu no Yaiba Season 1 memperkenalkan perjalanan Tanjiro Kamado, seorang pemuda baik hati yang keluarganya dibantai oleh iblis dan adik perempuannya, Nezuko, berubah menjadi setengah iblis. Demi mencari cara mengembalikan Nezuko menjadi manusia, Tanjiro berlatih keras untuk bergabung dengan Korps Pembasmi Iblis. Musim pertama ini memikat penonton lewat perpaduan emosi ikatan kakak-beradik yang hangat, alur pelatihan yang terstruktur, serta kualitas animasi pertarungan pedang bergaya lukisan tradisional Jepang dari studio Ufotable yang luar biasa memukau.', 'assets/posters/poster_1796332768_403.jpg', '2026-12-03 21:19:28', 'Demon Slayer: Kimetsu no Yaiba (Kimetsu no Yaiba)', 'Adventure'),
(22, 3, 'Demon Slayer: Kimetsu no Yaiba (Mugen Train Arc & Entertainment District Arc)', 'Anime', '2021-2022', '', '-', 0, 'Season 2 meningkatkan skala ketegangan secara drastis saat Tanjiro bersama rekan-rekannya bekerja sama dengan para Hashira (pilar terkuat Korps Pembasmi Iblis) untuk menghadapi iblis bulan atas. Setelah menyajikan akhir yang sangat emosional pada bagian kereta api Mugen Train, paruh kedua di Distrik Hiburan menampilkan salah satu pertarungan anime paling spektakuler dan intens secara visual melawan iblis tingkat atas Daki dan Gyutaro.', 'assets/posters/poster_1796332913_895.jpg', '2026-12-03 21:21:53', 'Demon Slayer: Kimetsu no Yaiba (Kimetsu no Yaiba)', 'Action'),
(23, 3, 'Night Has Come', '', '2023', '', '-', 0, 'Night Has Come mengisahkan para siswa kelas 2-3 SMA Yooil yang tiba-tiba dipaksa memainkan permainan Mafia mematikan di dunia nyata saat sedang menjalani retret sekolah di sebuah pusat pelatihan terpencil tanpa sinyal maupun akses keluar. Setiap hari, para siswa harus melakukan pemungutan suara untuk mengeksekusi seseorang yang dicurigai sebagai Mafia, sementara di malam hari para Mafia membunuh target mereka secara brutal. Ketegangan psikologis yang intens, rasa saling curiga yang menghancurkan persahabatan, serta teka-teki di balik dalang permainan menjadikan serial ini tontonan survival thriller yang mencekam dan penuh kejutan hingga akhir.', 'assets/posters/poster_1796333409_565.jpg', '2026-12-03 21:30:09', '', 'Thriller'),
(24, 3, 'Demon Slayer: Kimetsu no Yaiba (Swordsmith Village Arc)', '', '2023', '', '-', 0, 'Season 3 membawa Tanjiro ke desa rahasia para penempa pedang untuk memperbaiki senjatanya yang rusak, namun desa tersebut mendadak diserang oleh dua iblis bulan atas sekaligus. Di musim ini, penonton disuguhi aksi memukau dari Hashira Kabut (Muichiro Tokito) dan Hashira Cinta (Mitsuri Kanroji), sekaligus perkembangan besar pada kondisi Nezuko yang menjadi titik balik penting bagi keseluruhan cerita.', 'assets/posters/poster_1796333644_319.jpg', '2026-12-03 21:34:04', 'Demon Slayer: Kimetsu no Yaiba (Kimetsu no Yaiba)', 'Action'),
(25, 3, 'Demon Slayer: Kimetsu no Yaiba (Hashira Training Arc)', '', '2024', '', '-', 0, 'Berfungsi sebagai jembatan menuju pertempuran terakhir, Season 4 berfokus pada latihan fisik ekstrem yang dipimpin langsung oleh para Hashira untuk mempersiapkan seluruh anggota Korps Pembasmi Iblis menghadapi raja iblis Muzan Kibutsuji. Meski memiliki ritme yang lebih tenang dan penuh interaksi komedi antarkarakter di paruh awal, musim ini ditutup dengan episode terakhir yang sangat epik dan menegangkan saat seluruh anggota korps terjebak masuk ke dalam Kastel Tanpa Batas (Infinity Castle).', 'assets/posters/poster_1796333781_500.jpg', '2026-12-03 21:36:21', 'Demon Slayer: Kimetsu no Yaiba (Kimetsu no Yaiba)', 'Action'),
(27, 3, 'Firefly Wedding (Hotaru no Yomeiri)', '', '2026', '', '-', 0, 'Berlatar di era Meiji Jepang, Firefly Wedding mengikuti kisah Satoko Kirigaya, seorang putri keluarga bangsawan terhormat yang divonis tidak berumur panjang karena penyakit jantung bawaan dan hanya berharap bisa menikah demi kehormatan keluarganya sebelum meninggal. Rencana hidupnya berubah drastis ketika ia diculik dan nyaris dibunuh oleh Shinpei Goto, seorang pembunuh bayaran kejam dari pulau pelacuran, hingga Satoko nekat melamar Shinpei demi menyelamatkan nyawanya sendiri. Perpaduan romansa gelap yang intens, dinamika karakter antara gadis bangsawan yang cerdas dan pembunuh yang sangat obsesif namun setia, serta ketegangan intrik era Meiji menjadikan cerita ini sangat memikat dan penuh emosi.', 'assets/posters/poster_1796338052_626.jpg', '2026-12-03 21:49:20', '', 'Romance'),
(28, 3, 'I Made Friends with the Second Prettiest Girl in My Class (Class de 2-banme ni Kawaii Onnanoko to Tomodachi ni Natta)', 'Anime', '2026', '', '-', 0, 'I Made Friends with the Second Prettiest Girl in My Class mengisahkan Maki Maehara, seorang siswa penyendiri yang tidak memiliki teman di kelasnya hingga ia tanpa sengaja akrab dengan Umi Asanagi, siswi yang dijuluki sebagai gadis tercantik kedua di kelas mereka. Meski di sekolah Umi dikelilingi banyak teman dan terlihat populer, di balik itu ia diam-diam memiliki hobi membaca manga serta bermain gim yang sama dengan Maki, sehingga keduanya sering menghabiskan waktu bersama sepulang sekolah. Dengan alur perkembangan hubungan yang natural, interaksi yang hangat dan manis, serta dinamika persahabatan yang perlahan tumbuh menjadi cinta, serial ini menawarkan tontonan komedi romantis remaja yang ringan dan menenangkan.', 'assets/posters/poster_1796338332_557.jpg', '2026-12-03 22:52:12', '', 'Action'),
(29, 3, 'Kaya-chan Isn\'t Scary (Kaya-chan wa Kowakunai)', 'Anime', '2026', '', '-', 0, 'Kaya-chan Isn\'t Scary mengikuti kisah Kaya-chan, seorang anak taman kanak-kanak yang sering dianggap bermasalah dan menakutkan oleh guru maupun teman-temannya karena kerap bertingkah aneh. Namun, di balik sikapnya yang tampak nakal, guru bernama Chie-sensei menyadari bahwa Kaya sebenarnya memiliki kemampuan spiritual luar biasa untuk melihat dan memukul mundur roh-roh jahat berbahaya yang mengintai anak-anak di sekitarnya. Perpaduan kontras antara suasana ceria kehidupan TK dengan teror makhluk gaib yang menyeramkan, ditambah aksi menggemaskan namun mematikan dari Kaya saat melindungi orang lain, menjadikan serial ini tontonan horor-supernatural yang unik dan menegangkan.', 'assets/posters/poster_1796338572_163.jpg', '2026-12-03 22:56:12', '', 'Horror'),
(30, 1, 'Boku No Pico', 'Anime', '2014', '', '-', 0, 'Admin tidak menambahkan ulasan', 'assets/posters/poster_1796351717_141.jpg', '2026-12-04 02:35:17', '', 'Romance'),
(31, 1, 'Yosuga No Sora', 'Anime', '2026', '', '-', 0, '', 'assets/posters/poster_1796351931_525.jpg', '2026-12-04 02:38:51', '', 'Romance'),
(32, 1, 'Yorichin Beach Club', 'Anime', '2026', '', '-', 0, '', 'assets/posters/poster_1796352196_900.jpg', '2026-12-04 02:43:16', '', 'Drama'),
(33, 1, 'Naruto Original Series', 'Anime', '2002', '', '-', 0, 'Naruto Uzumaki, ninja muda penuh semangat yang menyegel Siluman Rubah Ekor Sembilan di tubuhnya, berjuang meraih pengakuan warga Konoha dan menjadi Hokage. Kisah persahabatan Tim 7, ujian Chunin, hingga pertarungan awal melawan Sasuke menjadi fondasi emosional yang kuat.', 'assets/posters/poster_1796352421_829.jpg', '2026-12-04 02:47:01', 'Naruto', 'Action'),
(34, 1, 'Naruto Shipuden', 'Series', '2007', '', '-', 0, 'Setelah berlatih selama dua setengah tahun bersama Jiraiya, Naruto kembali ke Konoha dengan kekuatan lebih matang di tengah ancaman organisasi Akatsuki. Konflik semakin kelam dan epik saat rahasia masa lalu Itachi, invasi Pain, hingga Perang Dunia Shinobi Keempat mulai terungkap.', 'assets/posters/poster_1796352542_471.jpg', '2026-12-04 02:49:02', 'Naruto', 'Action'),
(35, 1, 'Boruto: Naruto Next Generations (Sequel Series)', 'Anime', '2026', '', '-', 0, 'Berlatar di era damai pasca-perang saat Naruto menjabat sebagai Hokage Ketujuh, cerita beralih ke putranya, Boruto Uzumaki, serta generasi ninja baru. Nuansa modern dan misteri klan Otsutsuki membawa konflik baru yang menguji arti tekad dan warisan generasi sebelumnya.', 'assets/posters/poster_1796352657_769.jpg', '2026-12-04 02:50:57', 'Naruto', 'Action'),
(36, 1, 'The Last: Naruto the Movie', 'Anime', '2014', '', '-', 0, 'Dua tahun setelah Perang Dunia Shinobi Keempat, bulan mendekati Bumi dan mengancam menghancurkan dunia akibat rencana keturunan Hamura Otsutsuki. Film ini menjadi penutup kisah romansa Naruto dan Hinata yang paling dinantikan sekaligus menghadirkan aksi pertarungan yang berkesan.', 'assets/posters/poster_1796352751_357.jpg', '2026-12-04 02:52:31', 'Naruto', 'Action'),
(37, 1, 'Boruto: Naruto the Movie', 'Movie', '2015', '', '-', 0, 'Boruto yang merasa kurang diperhatikan ayahnya memilih jalan pintas saat mengikuti Ujian Chunin, hingga akhirnya menyadari beratnya tanggung jawab seorang Hokage. Klimaks pertarungan Naruto dan Sasuke bahu-membahu melawan Momoshiki menjadi salah satu momen aksi terbaik di semesta ini.', 'assets/posters/poster_1796352841_218.jpg', '2026-12-04 02:54:01', 'Naruto', 'Action'),
(38, 1, 'Road to Ninja: Naruto the Movie', 'Movie', '2012', '', '-', 0, 'Naruto dan Sakura terlempar ke dunia alternatif hasil genjutsu terbatas Tobi, tempat kepribadian rekan-rekan mereka terbalik dan orang tua Naruto masih hidup. Ceritanya menyentuh sisi rindu akan kehangatan keluarga yang selama ini tidak pernah dirasakan Naruto sejak kecil.', 'assets/posters/poster_1796352955_785.jpg', '2026-12-04 02:55:55', 'Naruto', 'Action'),
(39, 1, 'One Piece', 'Anime', '1999', '', '-', 0, 'Mengikuti perjalanan Monkey D. Luffy dan kru bajak laut Topi Jerami mengarungi lautan luas demi menemukan harta karun legendaris One Piece dan menjadi Raja Bajak Laut. Dari petualangan awal di East Blue, konflik emosional di Water 7 dan Marineford, hingga pertarungan besar di Wano dan Egghead, seri ini memadukan humor, persahabatan, misteri dunia, serta aksi pertarungan yang terus berkembang.', 'assets/posters/poster_1796353174_510.jpg', '2026-12-04 02:59:34', '', 'Adventure'),
(40, 1, 'Attack On Titan Season 2', 'Anime', '2017', '', '-', 0, 'Kemunculan Titan secara misterius di dalam Dinding Rose memaksa Pasukan Pengintai bertempur tanpa persiapan matang. Pengkhianatan dari rekan terdekat mengungkap identitas Titan Zirah dan Titan Kolosal sekaligus memperdalam misteri asal-usul para Titan.', 'assets/posters/poster_1796353333_450.jpg', '2026-12-04 03:02:13', 'Attack On Titan', 'Action'),
(41, 1, 'Attack On Titan Season 3', 'Anime', '2018', '', '-', 0, 'Ancaman kini tidak hanya datang dari Titan, tetapi juga intrik politik pemerintahan kerajaan di balik tembok. Pertempuran hidup dan mati merebut kembali Distrik Shiganshina akhirnya membuka pintu ruang bawah tanah rumah Eren yang mengungkap kebenaran pahit tentang dunia luar.', 'assets/posters/poster_1796353439_205.jpg', '2026-12-04 03:03:59', 'Attack On Titan', 'Action'),
(42, 1, 'Attack on Titan: The Final Season S4', 'Anime', '2020', '', '-', 0, 'Empat tahun setelah kebenaran dunia luar terungkap, sudut pandang bergeser ke seberang lautan di negara Marley yang terus dilanda perang. Konflik moral antara balas dendam, kebebasan, dan pemusnahan massal mencapai puncaknya dalam penutup kisah yang kelam, tragis, dan penuh emosi.', 'assets/posters/poster_1796353546_656.jpg', '2026-12-04 03:05:46', 'Attack On Titan', 'Action'),
(43, 1, 'Kaiju No. 8 (Season 1)', 'Anime', '2024', '', '-', 0, 'Kafka Hibino, pria 32 tahun yang bekerja sebagai pembersih bangkai monster, mendapatkan kesempatan kedua mengejar mimpi masa kecilnya setelah tubuhnya tanpa sengaja menyatu dengan parasit Kaiju. Sembari menyembunyikan identitasnya sebagai Kaiju No. 8 yang diburu, ia berjuang lolos seleksi Pasukan Pertahanan demi bertarung di sisi sahabat masa kecilnya, Mina Ashiro.', 'assets/posters/poster_1796353799_790.jpg', '2026-12-04 03:09:59', 'Kaiju No. 8', 'Horror'),
(44, 1, 'Kaiju No. 8 (Season 2)', 'Anime', '2025', '', '-', 0, 'Setelah identitas aslinya terungkap ke publik dan jajaran petinggi Pasukan Pertahanan, Kafka ditempatkan di Divisi Pertama di bawah komando Kapten Gen Narumi untuk membuktikan dirinya sebagai aset tempur manusia. Ancaman Kaiju cerdas bernomor dan rencana licik Kaiju No. 9 memaksa seluruh pasukan menghadapi pertempuran berskala jauh lebih besar.', 'assets/posters/poster_1796353886_802.jpg', '2026-12-04 03:11:26', 'Kaiju No. 8', 'Action'),
(45, 1, 'Solo Leveling Season 2: Arise from the Shadow', 'Series', '2025', '', '-', 0, 'Kini menguasai kekuatan Shadow Monarch dan memimpin pasukan bayangan, Jin-woo terus menaklukkan dungeon tingkat tinggi sambil menyembunyikan kekuatan aslinya demi menyelamatkan sang ibu. Intensitas pertarungan meningkat pesat saat ia dievaluasi ulang sebagai Hunter peringkat S dan menghadapi krisis besar di Pulau Jeju.', 'assets/posters/poster_1796354230_912.jpg', '2026-12-04 03:17:10', 'Solo Leveling', 'Action'),
(46, 1, 'Jujutsu Kaisen Season 1', 'Anime', '2020', '', '-', 0, 'Yuji Itadori, siswa SMA berfisik luar biasa, menelan jari kutukan legendaris Ryomen Sukuna demi menyelamatkan teman-temannya dan menjadi wadah bagi sang Raja Kutukan. Di bawah bimbingan penyihir terkuat Satoru Gojo, Yuji bergabung dengan SMK Jujutsu Tokyo untuk memburu jari-jari Sukuna yang tersisa sambil menghadapi ancaman roh kutukan tingkat tinggi.', 'assets/posters/poster_1796354387_543.jpg', '2026-12-04 03:19:47', 'Jujutsu Kaisen', 'Action'),
(47, 1, 'Jujutsu Kaisen 0: The Movie (Prekuel)', 'Movie', '2021', '', '-', 0, 'Berlatar satu tahun sebelum kisah Yuji Itadori, Yuta Okkotsu yang dihantui arwah kutukan sahabat masa kecilnya, Rika Orimoto, dibimbing Satoru Gojo untuk mengendalikan kekuatan besar di dalam dirinya. Konflik memuncak saat pengguna kutukan ekstremis Suguru Geto melancarkan Parade Malam Seratus Iblis untuk memusnahkan manusia biasa.', 'assets/posters/poster_1796354460_364.jpg', '2026-12-04 03:21:00', 'Jujutsu Kaisen', 'Action'),
(48, 1, 'Jujutsu Kaisen Season 2: Hidden Inventory / Premature Death & Shibuya Incident', 'Anime', '2023', '', '-', 0, 'Diawali kilas balik masa muda Satoru Gojo dan Suguru Geto yang mengubah takdir dunia penyihir, cerita berlanjut ke malam Halloween di Shibuya tempat aliansi kutukan menjebak Gojo. Pertempuran skala besar tanpa ampun menghancurkan kota dan membawa konsekuensi kelam yang mengguncang seluruh komunitas Jujutsu.', 'assets/posters/poster_1796354542_877.jpg', '2026-12-04 03:22:22', 'Jujutsu Kaisen', 'Action'),
(49, 3, 'Jujutsu Kaisen Season 3: The Culling Game Part 1', 'Anime', '2026', '', '-', 0, 'Pasca kehancuran Shibuya, Yuji Itadori menjadi buronan petinggi Jujutsu sekaligus target eksekusi Yuta Okkotsu, sebelum mereka bersekutu menggagalkan rencana Kenjaku. Yuji, Megumi, dan Yuta mulai memasuki koloni permainan kematian Culling Game untuk mengumpulkan poin, merekrut sekutu kuat seperti Kinji Hakari, serta mencari cara menyelamatkan Tsumiki dan Satoru Gojo.', 'assets/posters/poster_1796354998_477.jpg', '2026-12-04 03:29:58', 'Jujutsu Kaisen', 'Action'),
(50, 3, 'Jujutsu Kaisen Season 3: The Culling Game Part 2', 'Anime', '2026', '', '-', 0, 'Konflik di dalam koloni Culling Game semakin memanas dengan kemunculan para penyihir kuno mematikan dan kutukan tingkat khusus yang menguji batas kemampuan tiap karakter. Di tengah kekacauan pertempuran di berbagai koloni, rencana tersembunyi Sukuna dan Kenjaku mulai bergerak menuju titik balik paling krusial bagi nasib dunia penyihir.', 'assets/posters/poster_1796355091_856.jpg', '2026-12-04 03:31:31', 'Jujutsu Kaisen', 'Action'),
(51, 3, 'The Avengers (2012)', 'Movie', '2012', '', '-', 0, 'Nick Fury, direktur agensi perdamaian S.H.I.E.L.D., menyatukan tim pahlawan super terhebat di Bumi—Iron Man, Captain America, Thor, Hulk, Black Widow, dan Hawkeye—untuk menghentikan Loki yang berencana menginvasi Bumi menggunakan Tesseract dan pasukan alien Chitauri. Perpaduan aksi blockbuster, dinamika konflik antar ego pahlawan, serta pertempuran ikonik di New York menjadikannya tonggak sejarah film superhero.', 'assets/posters/poster_1796355340_276.jpg', '2026-12-04 03:33:43', 'Avanger', 'Action'),
(52, 3, 'Avengers: Age of Ultron (2015)', 'Movie', '2015', '', '-', 0, 'Upaya Tony Stark dan Bruce Banner menciptakan program kecerdasan buatan penjaga perdamaian dunia berbalik menjadi bencana ketika Ultron bangkit dan bertekad memusnahkan umat manusia demi evolusi. Tim Avengers harus bersatu kembali menghadapi pasukan robot mematikan sekaligus kemunculan saudara kembar berkekuatan super, Wanda dan Pietro Maximoff, serta lahirnya Vision.', 'assets/posters/poster_1796355446_234.jpg', '2026-12-04 03:37:26', 'Avanger', 'Action'),
(53, 3, 'Avengers: Infinity War (2018)', 'Movie', '2018', '', '-', 0, 'Para anggota Avengers yang sempat terpecah harus bekerja sama dengan Guardians of the Galaxy, Doctor Strange, dan Black Panther untuk menghentikan Thanos sebelum ia mengumpulkan keenam Infinity Stones. Dengan tensi tinggi di berbagai front pertempuran dan penjahat yang memiliki motivasi kuat, film ini menghadirkan akhir cerita yang mengejutkan dan penuh ketegangan.', 'assets/posters/poster_1796355528_953.jpg', '2026-12-04 03:38:48', 'Avanger', 'Action'),
(54, 3, 'Avengers: Endgame (2019)', 'Movie', '2019', '', '-', 0, 'Lima tahun setelah jentikan jari Thanos melenyapkan separuh kehidupan di alam semesta, para pahlawan yang tersisa menjalankan misi berisiko tinggi menjelajahi waktu demi membalikkan keadaan. Penuh nostalgia, pengorbanan emosional, dan pertempuran kolosal terakhir melawan pasukan Thanos, film ini menjadi penutup epik bagi Infinity Saga.', 'assets/posters/poster_1796355591_792.jpg', '2026-12-04 03:39:51', 'Avanger', 'Action'),
(55, 3, 'Avengers: Doomsday (2026)', 'Movie', '2026', '', '-', 0, 'Ancaman baru berskala multiverse muncul lewat sosok jenius dan kejam Victor von Doom (Doctor Doom) yang mengguncang stabilitas realitas. Para pahlawan generasi baru Avengers bersama sekutu dari berbagai semesta terpaksa bersatu menghadapi krisis eksistensial yang menjadi pembuka jalan menuju bentrokan puncak di Secret Wars.', 'assets/posters/poster_1796355656_401.jpg', '2026-12-04 03:40:56', 'Avanger', 'Action');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_comments`
--
ALTER TABLE `user_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_ratings`
--
ALTER TABLE `user_ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_watch` (`watchlist_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_watchlist`
--
ALTER TABLE `user_watchlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wl` (`username`,`watchlist_id`);

--
-- Indexes for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_comments`
--
ALTER TABLE `user_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_ratings`
--
ALTER TABLE `user_ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_watchlist`
--
ALTER TABLE `user_watchlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `watchlist`
--
ALTER TABLE `watchlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_ratings`
--
ALTER TABLE `user_ratings`
  ADD CONSTRAINT `user_ratings_ibfk_1` FOREIGN KEY (`watchlist_id`) REFERENCES `watchlist` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_ratings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
