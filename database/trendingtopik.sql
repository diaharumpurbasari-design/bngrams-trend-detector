-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 03:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trendingtopik`
--

-- --------------------------------------------------------

--
-- Table structure for table `kaunter`
--

CREATE TABLE `kaunter` (
  `kaunter` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kaunter`
--

INSERT INTO `kaunter` (`kaunter`) VALUES
(1);

-- --------------------------------------------------------

--
-- Table structure for table `twitter`
--

CREATE TABLE `twitter` (
  `id` int(11) NOT NULL,
  `time_slot` int(11) NOT NULL,
  `waktu` varchar(100) DEFAULT NULL,
  `isi_twit` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `twitter`
--

INSERT INTO `twitter` (`id`, `time_slot`, `waktu`, `isi_twit`) VALUES
(1, 1, '2026-11-25 16:43:33', 'Tebak sarana KRL apa yang gangguan'),
(2, 1, '2026-11-25 16:43:33', '@tutorialbacot Selamat malam Kak. Mohon maaf tidak tersedia perjalanan KRL rute tersebut ya. Perjalanan rute Lemah Abang-Cikarang tersedia perjalanan KA lokal Commuter Line Walahar/Commuter Line Jatiluhur. Untuk rute Lemah Abang-Haurgeulis tidak tersedia perjalanan KA langsung. Silakan bisa'),
(3, 1, '2026-11-25 16:43:33', 'naik KRL turun Cikini/Gondangdia lanjut bajaj (via @NugrahaPinta)'),
(4, 1, '2026-11-25 16:43:33', 'gol lagi !!!!! #YNWA48 3 vs 0 #KemalTJArsenal waduuuh gimana nih nasib kemal tj huhuhu'),
(5, 1, '2026-11-25 16:43:33', '@Wilefen  Berikut ini link jadwal KRL http://t.co/Bn9lZb133X …'),
(6, 1, '2026-11-25 16:43:33', '@Nacharl Ruas Tol Cawang - Tj Priok dkelola @SenkomCMNP'),
(7, 1, '2026-11-25 16:43:33', '@inggridpitaloka, jadwal KRL dari Jakarta Kota ke Bogor, tersedia setiap saat. Info lengkap, follow: @CommuterLine #2'),
(8, 1, '2026-11-25 16:43:33', '@inggridpitaloka, dari Lemah Abang naik KA Lokal hingga Jakarta Kota: 05.25, 06.10, 06.19, 13.09, 17.41 WIB. Lalu ke Bogor naik KRL #1'),
(9, 1, '2026-11-25 16:43:33', '15.33 WIB #Tol_CTC Tj Duren - Slipi PADAT, kepadatan Keluar Slipi.'),
(10, 1, '2026-11-25 16:43:33', '@Langgeng_LG Dari Arah Bekasi di Manggarai tidak bisa masuk ke Jalur 4, Krl hanya bisa masuk di jalur 1,2 atau 3.'),
(11, 1, '2026-11-25 16:43:33', '@vii_weii Posisi saat ini berangkat sta Depok. Untuk mengetahui posisi KRL silahkan lihat http://t.co/y5WZd88X0a (kode stasiun)'),
(12, 1, '2026-11-25 16:43:33', '09.17 Mulai terjadi kepadatan di KM 42 Tol JORR arah Kp. Rambutan ke Tj. Priuk.'),
(13, 1, '2026-11-25 16:43:33', '09.00 WIB jadi begini nih kondisi sekarang... Bus TJ dibuat Contra Flow arah Monas. http://t.co/MmbK99CZq6 (via @estikaratri)'),
(14, 1, '2026-11-25 16:43:33', 'tj priok ke senen kira2 lewat mana ya yg gak banjir. (via @Anwarkhoiruddin)'),
(15, 1, '2026-11-25 16:43:33', '06:57 Arus  Lalin Jl.Cacing arah Tj  Priuk (pertigaan semper), padat ( foto:RT @tikawhyuningsih) http://t.co/eM3NSlIShu'),
(16, 1, '2026-11-25 16:43:33', '@stzulaikhah Krl dari Tanah Abang-Jatinegara tidak berhenti di Pasar Senen tapi dari arah sebaliknya berhenti.'),
(17, 1, '2026-11-25 16:43:33', '@luthfiadzkia Bekasi-Pondok Ranji transit di Manggarai dan Tanah Abang, Krl beroperasi normal.'),
(18, 1, '2026-11-25 16:43:33', '@dhani_utami Sta Sudirman tetap bisa dilalui Krl.'),
(19, 1, '2026-11-25 16:43:33', 'Selamat pagi #RekanCommuters, KRL beroperasi normal dan u/ sta Kampung Bandan kecepatan Krl masih dibatasi hnya 5Km/Jam berdampak antrian KA'),
(20, 1, '2026-11-25 16:43:33', 'KRL kerap kebanjiran, Ahok usul bangun jalur kereta layang http://t.co/hgLB3zspaE'),
(21, 1, '2026-11-25 16:43:33', '@BlackSoleh KRL Lintas Serpong beroperasi normal.'),
(22, 1, '2026-11-25 16:43:33', '@bangmul Jika tidak ada kendala KRL akan beropersi normal.'),
(23, 1, '2026-11-25 16:43:33', '@BanieXF Anda bisa turun di Sta Gang Sentiong lalu naik KRl tujuan Depok/Bogor untuk bisa berhenti di Sta Ps Senen'),
(24, 1, '2026-11-25 16:43:33', '@AlmaidaNissa KRL lintas Serpong beroperasi normal.'),
(25, 1, '2026-11-25 16:43:33', '@ningmuliana Silahkan menghubungi 021 380 7777 untuk konfirmasi barang anda yang tertinggal di rangkaian KRL'),
(26, 1, '2026-11-25 16:43:33', 'Sekarang naik KRL selain pakai KMT, bisa juga dgn Flazz. Udah coba? :) http://t.co/hMMpn3Zp9f'),
(27, 1, '2026-11-25 16:43:33', '@firfirdha Silahkan menghubungi 021 380 7777 untuk konfirmasi barang anda yang tertinggal di rangkaian KRL.'),
(28, 1, '2026-11-25 16:43:33', '@nataliamualim Anda bisa naik KRL tujuan Jatinegara.'),
(29, 1, '2026-11-25 16:43:33', '@ErzaErnanda Kampung Bandan arah Tanah Abang KRL beroperasi normal.'),
(30, 1, '2026-11-25 16:43:33', '@fajrinayu Lintas Serpong sore ini KRL beroperasi normal.'),
(31, 1, '2026-11-25 16:43:33', '@mikaelry KRL Jakarta Kota-Bogor beroperasi normal.'),
(32, 1, '2026-11-25 16:43:33', '18.08: RT @doniruci: Tol Bandara arah Tj Priuk padat merayap. http://t.co/BhqVnOaCVl'),
(33, 1, '2026-11-25 16:43:33', '@Ridanos, normal, untuk perjalanan KRL lintas Rajawali-Jatinegara sudah kembali normal.'),
(34, 1, '2026-11-25 16:43:33', '@leemei83, untuk perjalanan KRL Kp Bandan-Duri mengalami antrian krn di Kp Bandan msh ada gengan air dan KRL diatur kec. 5 KM/Jam dilokasi.'),
(35, 1, '2026-11-25 16:43:33', '@earste, untuk perjalanan KRL dari stasiun Gang Sentiong tujuan Bogor telah beroperasi normal kembali.'),
(36, 1, '2026-11-25 16:43:33', '@brickbriks, tidak, KRL dari Depok tujuan Jatinegara tidak berhenti di Pasarsenen tetapi kalau arah sebaliknya berhenti di Pasarsenen.'),
(37, 1, '2026-11-25 16:43:33', ':D “@GankRasti: ♥ ”@global101fm: #NP : #rasti —cuma coba-coba #TJ #LoveFebruary w/ @RaeynnVarsi &amp; @IndisJhow @WarnerMusicID'),
(38, 1, '2026-11-25 16:43:33', 'KRL Commuter Line tabrak seorang wanita di Depok http://t.co/89aRY0Hicd'),
(39, 1, '2026-11-25 16:43:33', 'Jln I gusti ngurah rai padat arah klender, depan PMI ada bus antar jemput TNI mogok di jalur TJ, sapa suruh?? (via @Coverbancustom)'),
(40, 1, '2026-11-25 16:43:33', '@novianaandeyadi, normal, untuk lintas perjalanan KRL Serpong-Tanahabang pp beroperasi normal.'),
(41, 1, '2026-11-25 16:43:33', '@acipa_cipa @pericaads, terima kasih atas laporan dari Anda, laporan Anda mengenai rangkaian KRL yg AC tidak berfungsi dengan maksimal #1'),
(42, 1, '2026-11-25 16:43:33', '@FSayabana Untuk lintas Bekasi perjalanan Krl normal.'),
(43, 1, '2026-11-25 16:43:33', '@MrIrfan_Surya Tidak ada jadwal Krl pemberangkatan awal Manggarai-Depok  kecuali jika ada Krl yang mengalami keterlambatan dan Potong relasi'),
(44, 1, '2026-11-25 16:43:33', '@brickbriks Krl dari Jatinegara-Depok/Bogor berhenti di Pasa Senen.'),
(45, 1, '2026-11-25 16:43:33', '@DaniarAziz Sta Kampung Bandan sudah bisa dilalui Krl.'),
(46, 1, '2026-11-25 16:43:33', '@ichaSwarovski Selesai perbaikan Kawat LAA di sta Kramat, Jam 15.25 perjalanan KRL kembali normal.'),
(47, 1, '2026-11-25 16:43:33', '@luvely_3mma Sta Kampung Bandan sudah bisa dilalui Krl.'),
(48, 1, '2026-11-25 16:43:33', '@laladudayev Sta Kampung Bandan sudah bisa dilalui Krl.'),
(49, 1, '2026-11-25 16:43:33', '@lutpinugroho Selesai perbaikan Kawat LAA di sta Kramat, Jam 15.25 perjalanan KRL kembali normal.'),
(50, 1, '2026-11-25 16:43:33', '@faizalmunand Selesai perbaikan Kawat LAA di sta Kramat, Jam 15.25 perjalanan KRL kembali normal.');

-- --------------------------------------------------------

--
-- Table structure for table `twitter_processing`
--

CREATE TABLE `twitter_processing` (
  `id` int(11) NOT NULL,
  `time_slot` int(11) NOT NULL DEFAULT 1,
  `waktu` varchar(100) DEFAULT NULL,
  `isi_twit` text DEFAULT NULL,
  `cleaned` text DEFAULT NULL,
  `case_folding` text DEFAULT NULL,
  `normalized` text DEFAULT NULL,
  `tokenized` text DEFAULT NULL,
  `stopword_removed` text DEFAULT NULL,
  `stemmed` text DEFAULT NULL,
  `case_folded` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `twitter_processing`
--

INSERT INTO `twitter_processing` (`id`, `time_slot`, `waktu`, `isi_twit`, `cleaned`, `case_folding`, `normalized`, `tokenized`, `stopword_removed`, `stemmed`, `case_folded`) VALUES
(1, 1, '2026-11-25 16:43:33', 'Tebak sarana KRL apa yang gangguan', 'Tebak sarana KRL apa yang gangguan', NULL, 'tebak sarana krl apa yang gangguan', '[\"tebak\",\"sarana\",\"krl\",\"apa\",\"yang\",\"gangguan\"]', 'tebak sarana krl gangguan', 'tebak sarana krl ganggu', 'tebak sarana krl apa yang gangguan'),
(2, 1, '2026-11-25 16:43:33', '@tutorialbacot Selamat malam Kak. Mohon maaf tidak tersedia perjalanan KRL rute tersebut ya. Perjalanan rute Lemah Abang-Cikarang tersedia perjalanan KA lokal Commuter Line Walahar/Commuter Line Jatiluhur. Untuk rute Lemah Abang-Haurgeulis tidak tersedia perjalanan KA langsung. Silakan bisa', 'Selamat malam Kak Mohon maaf tidak tersedia perjalanan KRL rute tersebut ya Perjalanan rute Lemah Abang Cikarang tersedia perjalanan KA lokal Commuter Line Walahar Commuter Line Jatiluhur Untuk rute Lemah Abang Haurgeulis tidak tersedia perjalanan KA langsung Silakan bisa', NULL, 'selamat malam kak mohon maaf tidak tersedia perjalanan krl rute tersebut ya perjalanan rute lemah abang cikarang tersedia perjalanan ka lokal commuter line walahar commuter line jatiluhur untuk rute lemah abang haurgeulis tidak tersedia perjalanan ka langsung silakan bisa', '[\"selamat\",\"malam\",\"kak\",\"mohon\",\"maaf\",\"tidak\",\"tersedia\",\"perjalanan\",\"krl\",\"rute\",\"tersebut\",\"ya\",\"perjalanan\",\"rute\",\"lemah\",\"abang\",\"cikarang\",\"tersedia\",\"perjalanan\",\"ka\",\"lokal\",\"commuter\",\"line\",\"walahar\",\"commuter\",\"line\",\"jatiluhur\",\"untuk\",\"rute\",\"lemah\",\"abang\",\"haurgeulis\",\"tidak\",\"tersedia\",\"perjalanan\",\"ka\",\"langsung\",\"silakan\",\"bisa\"]', 'selamat malam kak mohon maaf tidak tersedia perjalanan krl rute ya perjalanan rute lemah abang cikarang tersedia perjalanan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak tersedia perjalanan ka langsung silakan', 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'selamat malam kak mohon maaf tidak tersedia perjalanan krl rute tersebut ya perjalanan rute lemah abang cikarang tersedia perjalanan ka lokal commuter line walahar commuter line jatiluhur untuk rute lemah abang haurgeulis tidak tersedia perjalanan ka langsung silakan bisa'),
(3, 1, '2026-11-25 16:43:33', 'naik KRL turun Cikini/Gondangdia lanjut bajaj (via @NugrahaPinta)', 'naik KRL turun Cikini Gondangdia lanjut bajaj via', NULL, 'naik krl turun cikini gondangdia lanjut bajaj via', '[\"naik\",\"krl\",\"turun\",\"cikini\",\"gondangdia\",\"lanjut\",\"bajaj\",\"via\"]', 'krl turun cikini gondangdia bajaj via', 'krl turun cikin gondangdia bajaj via', 'naik krl turun cikini gondangdia lanjut bajaj via'),
(4, 1, '2026-11-25 16:43:33', 'gol lagi !!!!! #YNWA48 3 vs 0 #KemalTJArsenal waduuuh gimana nih nasib kemal tj huhuhu', 'gol lagi vs waduuuh gimana nih nasib kemal tj huhuhu', NULL, 'gol lagi vs waduh gimana nih nasib kemal tj huhuhu', '[\"gol\",\"lagi\",\"vs\",\"waduh\",\"gimana\",\"nih\",\"nasib\",\"kemal\",\"tj\",\"huhuhu\"]', 'gol vs gimana nih nasib kemal tj huhuhu', 'gol vs gimana nih nasib mal tj huhuhu', 'gol lagi vs waduuuh gimana nih nasib kemal tj huhuhu'),
(5, 1, '2026-11-25 16:43:33', '@Wilefen  Berikut ini link jadwal KRL http://t.co/Bn9lZb133X …', 'Berikut ini link jadwal KRL', NULL, 'berikut ini link jadwal krl', '[\"berikut\",\"ini\",\"link\",\"jadwal\",\"krl\"]', 'link jadwal krl', 'link jadwal krl', 'berikut ini link jadwal krl'),
(6, 1, '2026-11-25 16:43:33', '@Nacharl Ruas Tol Cawang - Tj Priok dkelola @SenkomCMNP', 'Ruas Tol Cawang Tj Priok dkelola', NULL, 'ruas tol cawang tj priok dkelola', '[\"ruas\",\"tol\",\"cawang\",\"tj\",\"priok\",\"dkelola\"]', 'ruas tol cawang tj priok dkelola', 'ruas tol cawang tj priok dkelola', 'ruas tol cawang tj priok dkelola'),
(7, 1, '2026-11-25 16:43:33', '@inggridpitaloka, jadwal KRL dari Jakarta Kota ke Bogor, tersedia setiap saat. Info lengkap, follow: @CommuterLine #2', 'jadwal KRL dari Jakarta Kota ke Bogor tersedia setiap saat Info lengkap follow', NULL, 'jadwal krl dari jakarta kota ke bogor tersedia setiap saat info lengkap follow', '[\"jadwal\",\"krl\",\"dari\",\"jakarta\",\"kota\",\"ke\",\"bogor\",\"tersedia\",\"setiap\",\"saat\",\"info\",\"lengkap\",\"follow\"]', 'jadwal krl jakarta kota bogor tersedia info lengkap follow', 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'jadwal krl dari jakarta kota ke bogor tersedia setiap saat info lengkap follow'),
(8, 1, '2026-11-25 16:43:33', '@inggridpitaloka, dari Lemah Abang naik KA Lokal hingga Jakarta Kota: 05.25, 06.10, 06.19, 13.09, 17.41 WIB. Lalu ke Bogor naik KRL #1', 'dari Lemah Abang naik KA Lokal hingga Jakarta Kota WIB Lalu ke Bogor naik KRL', NULL, 'dari lemah abang naik ka lokal hingga jakarta kota wib lalu ke bogor naik krl', '[\"dari\",\"lemah\",\"abang\",\"naik\",\"ka\",\"lokal\",\"hingga\",\"jakarta\",\"kota\",\"wib\",\"lalu\",\"ke\",\"bogor\",\"naik\",\"krl\"]', 'lemah abang ka lokal jakarta kota wib bogor krl', 'lemah abang ka lokal jakarta kota wib bogor krl', 'dari lemah abang naik ka lokal hingga jakarta kota wib lalu ke bogor naik krl'),
(9, 1, '2026-11-25 16:43:33', '15.33 WIB #Tol_CTC Tj Duren - Slipi PADAT, kepadatan Keluar Slipi.', 'WIB Tj Duren Slipi PADAT kepadatan Keluar Slipi', NULL, 'wib tj duren slipi padat kepadatan keluar slipi', '[\"wib\",\"tj\",\"duren\",\"slipi\",\"padat\",\"kepadatan\",\"keluar\",\"slipi\"]', 'wib tj duren slipi padat kepadatan slipi', 'wib tj duren slip padat padat slip', 'wib tj duren slipi padat kepadatan keluar slipi'),
(10, 1, '2026-11-25 16:43:33', '@Langgeng_LG Dari Arah Bekasi di Manggarai tidak bisa masuk ke Jalur 4, Krl hanya bisa masuk di jalur 1,2 atau 3.', 'Dari Arah Bekasi di Manggarai tidak bisa masuk ke Jalur Krl hanya bisa masuk di jalur atau', NULL, 'dari arah bekasi di manggarai tidak bisa masuk ke jalur krl hanya bisa masuk di jalur atau', '[\"dari\",\"arah\",\"bekasi\",\"di\",\"manggarai\",\"tidak\",\"bisa\",\"masuk\",\"ke\",\"jalur\",\"krl\",\"hanya\",\"bisa\",\"masuk\",\"di\",\"jalur\",\"atau\"]', 'arah bekasi manggarai tidak masuk jalur krl masuk jalur', 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'dari arah bekasi di manggarai tidak bisa masuk ke jalur krl hanya bisa masuk di jalur atau'),
(11, 1, '2026-11-25 16:43:33', '@vii_weii Posisi saat ini berangkat sta Depok. Untuk mengetahui posisi KRL silahkan lihat http://t.co/y5WZd88X0a (kode stasiun)', 'Posisi saat ini berangkat sta Depok Untuk mengetahui posisi KRL silahkan lihat kode stasiun', NULL, 'posisi saat ini berangkat sta depok untuk mengetahui posisi krl silahkan lihat kode stasiun', '[\"posisi\",\"saat\",\"ini\",\"berangkat\",\"sta\",\"depok\",\"untuk\",\"mengetahui\",\"posisi\",\"krl\",\"silahkan\",\"lihat\",\"kode\",\"stasiun\"]', 'posisi berangkat sta depok posisi krl silahkan lihat kode stasiun', 'posis angkat sta depok posis krl silah lihat kode stasiun', 'posisi saat ini berangkat sta depok untuk mengetahui posisi krl silahkan lihat kode stasiun'),
(12, 1, '2026-11-25 16:43:33', '09.17 Mulai terjadi kepadatan di KM 42 Tol JORR arah Kp. Rambutan ke Tj. Priuk.', 'Mulai terjadi kepadatan di KM Tol JORR arah Kp Rambutan ke Tj Priuk', NULL, 'mulai terjadi kepadatan di kamu tol jorr arah kp rambutan ke tj priuk', '[\"mulai\",\"terjadi\",\"kepadatan\",\"di\",\"kamu\",\"tol\",\"jorr\",\"arah\",\"kp\",\"rambutan\",\"ke\",\"tj\",\"priuk\"]', 'kepadatan tol jorr arah kp rambutan tj priuk', 'padat tol jorr arah kp rambut tj priuk', 'mulai terjadi kepadatan di km tol jorr arah kp rambutan ke tj priuk'),
(13, 1, '2026-11-25 16:43:33', '09.00 WIB jadi begini nih kondisi sekarang... Bus TJ dibuat Contra Flow arah Monas. http://t.co/MmbK99CZq6 (via @estikaratri)', 'WIB jadi begini nih kondisi sekarang Bus TJ dibuat Contra Flow arah Monas via', NULL, 'wib jadi begini nih kondisi sekarang bus tj dibuat contra flow arah monas via', '[\"wib\",\"jadi\",\"begini\",\"nih\",\"kondisi\",\"sekarang\",\"bus\",\"tj\",\"dibuat\",\"contra\",\"flow\",\"arah\",\"monas\",\"via\"]', 'wib nih kondisi bus tj contra flow arah monas via', 'wib nih kondis bus tj contra flow arah monas via', 'wib jadi begini nih kondisi sekarang bus tj dibuat contra flow arah monas via'),
(14, 1, '2026-11-25 16:43:33', 'tj priok ke senen kira2 lewat mana ya yg gak banjir. (via @Anwarkhoiruddin)', 'tj priok ke senen kira lewat mana ya yg gak banjir via', NULL, 'tj priok ke senen kira lewat mana ya yang tidak banjir via', '[\"tj\",\"priok\",\"ke\",\"senen\",\"kira\",\"lewat\",\"mana\",\"ya\",\"yang\",\"tidak\",\"banjir\",\"via\"]', 'tj priok senen ya tidak banjir via', 'tj priok nen ya tidak banjir via', 'tj priok ke senen kira lewat mana ya yg gak banjir via'),
(15, 1, '2026-11-25 16:43:33', '06:57 Arus  Lalin Jl.Cacing arah Tj  Priuk (pertigaan semper), padat ( foto:RT @tikawhyuningsih) http://t.co/eM3NSlIShu', 'Arus Lalin Jl Cacing arah Tj Priuk pertigaan semper padat foto RT', NULL, 'arus lalin jalan cacing arah tj priuk pertigaan semper padat foto rt', '[\"arus\",\"lalin\",\"jalan\",\"cacing\",\"arah\",\"tj\",\"priuk\",\"pertigaan\",\"semper\",\"padat\",\"foto\",\"rt\"]', 'arus lalin jalan cacing arah tj priuk pertigaan semper padat foto', 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'arus lalin jl cacing arah tj priuk pertigaan semper padat foto rt'),
(16, 1, '2026-11-25 16:43:33', '@stzulaikhah Krl dari Tanah Abang-Jatinegara tidak berhenti di Pasar Senen tapi dari arah sebaliknya berhenti.', 'Krl dari Tanah Abang Jatinegara tidak berhenti di Pasar Senen tapi dari arah sebaliknya berhenti', NULL, 'krl dari tanah abang jatinegara tidak berhenti di pasar senen tapi dari arah sebaliknya berhenti', '[\"krl\",\"dari\",\"tanah\",\"abang\",\"jatinegara\",\"tidak\",\"berhenti\",\"di\",\"pasar\",\"senen\",\"tapi\",\"dari\",\"arah\",\"sebaliknya\",\"berhenti\"]', 'krl tanah abang jatinegara tidak berhenti pasar senen arah berhenti', 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'krl dari tanah abang jatinegara tidak berhenti di pasar senen tapi dari arah sebaliknya berhenti'),
(17, 1, '2026-11-25 16:43:33', '@luthfiadzkia Bekasi-Pondok Ranji transit di Manggarai dan Tanah Abang, Krl beroperasi normal.', 'Bekasi Pondok Ranji transit di Manggarai dan Tanah Abang Krl beroperasi normal', NULL, 'bekasi pondok ranji transit di manggarai dan tanah abang krl beroperasi normal', '[\"bekasi\",\"pondok\",\"ranji\",\"transit\",\"di\",\"manggarai\",\"dan\",\"tanah\",\"abang\",\"krl\",\"beroperasi\",\"normal\"]', 'bekasi pondok ranji transit manggarai tanah abang krl beroperasi normal', 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'bekasi pondok ranji transit di manggarai dan tanah abang krl beroperasi normal'),
(18, 1, '2026-11-25 16:43:33', '@dhani_utami Sta Sudirman tetap bisa dilalui Krl.', 'Sta Sudirman tetap bisa dilalui Krl', NULL, 'sta sudirman tetap bisa dilalui krl', '[\"sta\",\"sudirman\",\"tetap\",\"bisa\",\"dilalui\",\"krl\"]', 'sta sudirman krl', 'sta sudirm krl', 'sta sudirman tetap bisa dilalui krl'),
(19, 1, '2026-11-25 16:43:33', 'Selamat pagi #RekanCommuters, KRL beroperasi normal dan u/ sta Kampung Bandan kecepatan Krl masih dibatasi hnya 5Km/Jam berdampak antrian KA', 'Selamat pagi KRL beroperasi normal dan u sta Kampung Bandan kecepatan Krl masih dibatasi hnya Km Jam berdampak antrian KA', NULL, 'selamat pagi krl beroperasi normal dan you sta kampung bandan kecepatan krl masih dibatasi hnya kamu jam berdampak antrian ka', '[\"selamat\",\"pagi\",\"krl\",\"beroperasi\",\"normal\",\"dan\",\"you\",\"sta\",\"kampung\",\"bandan\",\"kecepatan\",\"krl\",\"masih\",\"dibatasi\",\"hnya\",\"kamu\",\"jam\",\"berdampak\",\"antrian\",\"ka\"]', 'selamat pagi krl beroperasi normal you sta kampung bandan kecepatan krl dibatasi hnya jam berdampak antrian ka', 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'selamat pagi krl beroperasi normal dan u sta kampung bandan kecepatan krl masih dibatasi hnya km jam berdampak antrian ka'),
(20, 1, '2026-11-25 16:43:33', 'KRL kerap kebanjiran, Ahok usul bangun jalur kereta layang http://t.co/hgLB3zspaE', 'KRL kerap kebanjiran Ahok usul bangun jalur kereta layang', NULL, 'krl kerap kebanjiran ahok usul bangun jalur kereta layang', '[\"krl\",\"kerap\",\"kebanjiran\",\"ahok\",\"usul\",\"bangun\",\"jalur\",\"kereta\",\"layang\"]', 'krl kerap kebanjiran ahok usul bangun jalur kereta layang', 'krl rap banjir ahok usul bangun jalur reta layang', 'krl kerap kebanjiran ahok usul bangun jalur kereta layang'),
(21, 1, '2026-11-25 16:43:33', '@BlackSoleh KRL Lintas Serpong beroperasi normal.', 'KRL Lintas Serpong beroperasi normal', NULL, 'krl lintas serpong beroperasi normal', '[\"krl\",\"lintas\",\"serpong\",\"beroperasi\",\"normal\"]', 'krl lintas serpong beroperasi normal', 'krl lintas rpong operas normal', 'krl lintas serpong beroperasi normal'),
(22, 1, '2026-11-25 16:43:33', '@bangmul Jika tidak ada kendala KRL akan beropersi normal.', 'Jika tidak ada kendala KRL akan beropersi normal', NULL, 'jika tidak ada kendala krl akan beropersi normal', '[\"jika\",\"tidak\",\"ada\",\"kendala\",\"krl\",\"akan\",\"beropersi\",\"normal\"]', 'tidak kendala krl beropersi normal', 'tidak ndala krl opers normal', 'jika tidak ada kendala krl akan beropersi normal'),
(23, 1, '2026-11-25 16:43:33', '@BanieXF Anda bisa turun di Sta Gang Sentiong lalu naik KRl tujuan Depok/Bogor untuk bisa berhenti di Sta Ps Senen', 'Anda bisa turun di Sta Gang Sentiong lalu naik KRl tujuan Depok Bogor untuk bisa berhenti di Sta Ps Senen', NULL, 'anda bisa turun di sta gang sentiong lalu naik krl tujuan depok bogor untuk bisa berhenti di sta ps senen', '[\"anda\",\"bisa\",\"turun\",\"di\",\"sta\",\"gang\",\"sentiong\",\"lalu\",\"naik\",\"krl\",\"tujuan\",\"depok\",\"bogor\",\"untuk\",\"bisa\",\"berhenti\",\"di\",\"sta\",\"ps\",\"senen\"]', 'turun sta gang sentiong krl tujuan depok bogor berhenti sta ps senen', 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'anda bisa turun di sta gang sentiong lalu naik krl tujuan depok bogor untuk bisa berhenti di sta ps senen'),
(24, 1, '2026-11-25 16:43:33', '@AlmaidaNissa KRL lintas Serpong beroperasi normal.', 'KRL lintas Serpong beroperasi normal', NULL, 'krl lintas serpong beroperasi normal', '[\"krl\",\"lintas\",\"serpong\",\"beroperasi\",\"normal\"]', 'krl lintas serpong beroperasi normal', 'krl lintas rpong operas normal', 'krl lintas serpong beroperasi normal'),
(25, 1, '2026-11-25 16:43:33', '@ningmuliana Silahkan menghubungi 021 380 7777 untuk konfirmasi barang anda yang tertinggal di rangkaian KRL', 'Silahkan menghubungi untuk konfirmasi barang anda yang tertinggal di rangkaian KRL', NULL, 'silahkan menghubungi untuk konfirmasi barang anda yang tertinggal di rangkaian krl', '[\"silahkan\",\"menghubungi\",\"untuk\",\"konfirmasi\",\"barang\",\"anda\",\"yang\",\"tertinggal\",\"di\",\"rangkaian\",\"krl\"]', 'silahkan menghubungi konfirmasi barang tertinggal rangkaian krl', 'silah hubung konfirmas barang tinggal rangkai krl', 'silahkan menghubungi untuk konfirmasi barang anda yang tertinggal di rangkaian krl'),
(26, 1, '2026-11-25 16:43:33', 'Sekarang naik KRL selain pakai KMT, bisa juga dgn Flazz. Udah coba? :) http://t.co/hMMpn3Zp9f', 'Sekarang naik KRL selain pakai KMT bisa juga dgn Flazz Udah coba', NULL, 'sekarang naik krl selain pakai kmt bisa juga dengan flazz udah coba', '[\"sekarang\",\"naik\",\"krl\",\"selain\",\"pakai\",\"kmt\",\"bisa\",\"juga\",\"dengan\",\"flazz\",\"udah\",\"coba\"]', 'krl pakai kmt flazz udah coba', 'krl paka kmt flazz udah coba', 'sekarang naik krl selain pakai kmt bisa juga dgn flazz udah coba'),
(27, 1, '2026-11-25 16:43:33', '@firfirdha Silahkan menghubungi 021 380 7777 untuk konfirmasi barang anda yang tertinggal di rangkaian KRL.', 'Silahkan menghubungi untuk konfirmasi barang anda yang tertinggal di rangkaian KRL', NULL, 'silahkan menghubungi untuk konfirmasi barang anda yang tertinggal di rangkaian krl', '[\"silahkan\",\"menghubungi\",\"untuk\",\"konfirmasi\",\"barang\",\"anda\",\"yang\",\"tertinggal\",\"di\",\"rangkaian\",\"krl\"]', 'silahkan menghubungi konfirmasi barang tertinggal rangkaian krl', 'silah hubung konfirmas barang tinggal rangkai krl', 'silahkan menghubungi untuk konfirmasi barang anda yang tertinggal di rangkaian krl'),
(28, 1, '2026-11-25 16:43:33', '@nataliamualim Anda bisa naik KRL tujuan Jatinegara.', 'Anda bisa naik KRL tujuan Jatinegara', NULL, 'anda bisa naik krl tujuan jatinegara', '[\"anda\",\"bisa\",\"naik\",\"krl\",\"tujuan\",\"jatinegara\"]', 'krl tujuan jatinegara', 'krl tuju jatinegara', 'anda bisa naik krl tujuan jatinegara'),
(29, 1, '2026-11-25 16:43:33', '@ErzaErnanda Kampung Bandan arah Tanah Abang KRL beroperasi normal.', 'Kampung Bandan arah Tanah Abang KRL beroperasi normal', NULL, 'kampung bandan arah tanah abang krl beroperasi normal', '[\"kampung\",\"bandan\",\"arah\",\"tanah\",\"abang\",\"krl\",\"beroperasi\",\"normal\"]', 'kampung bandan arah tanah abang krl beroperasi normal', 'kampung band arah tanah abang krl operas normal', 'kampung bandan arah tanah abang krl beroperasi normal'),
(30, 1, '2026-11-25 16:43:33', '@fajrinayu Lintas Serpong sore ini KRL beroperasi normal.', 'Lintas Serpong sore ini KRL beroperasi normal', NULL, 'lintas serpong sore ini krl beroperasi normal', '[\"lintas\",\"serpong\",\"sore\",\"ini\",\"krl\",\"beroperasi\",\"normal\"]', 'lintas serpong sore krl beroperasi normal', 'lintas rpong sore krl operas normal', 'lintas serpong sore ini krl beroperasi normal'),
(31, 1, '2026-11-25 16:43:33', '@mikaelry KRL Jakarta Kota-Bogor beroperasi normal.', 'KRL Jakarta Kota Bogor beroperasi normal', NULL, 'krl jakarta kota bogor beroperasi normal', '[\"krl\",\"jakarta\",\"kota\",\"bogor\",\"beroperasi\",\"normal\"]', 'krl jakarta kota bogor beroperasi normal', 'krl jakarta kota bogor operas normal', 'krl jakarta kota bogor beroperasi normal'),
(32, 1, '2026-11-25 16:43:33', '18.08: RT @doniruci: Tol Bandara arah Tj Priuk padat merayap. http://t.co/BhqVnOaCVl', 'RT Tol Bandara arah Tj Priuk padat merayap', NULL, 'rt tol bandara arah tj priuk padat merayap', '[\"rt\",\"tol\",\"bandara\",\"arah\",\"tj\",\"priuk\",\"padat\",\"merayap\"]', 'tol bandara arah tj priuk padat merayap', 'tol bandara arah tj priuk padat rayap', 'rt tol bandara arah tj priuk padat merayap'),
(33, 1, '2026-11-25 16:43:33', '@Ridanos, normal, untuk perjalanan KRL lintas Rajawali-Jatinegara sudah kembali normal.', 'normal untuk perjalanan KRL lintas Rajawali Jatinegara sudah kembali normal', NULL, 'normal untuk perjalanan krl lintas rajawali jatinegara sudah kembali normal', '[\"normal\",\"untuk\",\"perjalanan\",\"krl\",\"lintas\",\"rajawali\",\"jatinegara\",\"sudah\",\"kembali\",\"normal\"]', 'normal perjalanan krl lintas rajawali jatinegara normal', 'normal rjalan krl lintas rajawal jatinegara normal', 'normal untuk perjalanan krl lintas rajawali jatinegara sudah kembali normal'),
(34, 1, '2026-11-25 16:43:33', '@leemei83, untuk perjalanan KRL Kp Bandan-Duri mengalami antrian krn di Kp Bandan msh ada gengan air dan KRL diatur kec. 5 KM/Jam dilokasi.', 'untuk perjalanan KRL Kp Bandan Duri mengalami antrian krn di Kp Bandan msh ada gengan air dan KRL diatur kec KM Jam dilokasi', NULL, 'untuk perjalanan krl kp bandan duri mengalami antrian karena di kp bandan msh ada gengan air dan krl diatur kec kamu jam dilokasi', '[\"untuk\",\"perjalanan\",\"krl\",\"kp\",\"bandan\",\"duri\",\"mengalami\",\"antrian\",\"karena\",\"di\",\"kp\",\"bandan\",\"msh\",\"ada\",\"gengan\",\"air\",\"dan\",\"krl\",\"diatur\",\"kec\",\"kamu\",\"jam\",\"dilokasi\"]', 'perjalanan krl kp bandan duri mengalami antrian kp bandan msh gengan air krl diatur kec jam dilokasi', 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'untuk perjalanan krl kp bandan duri mengalami antrian krn di kp bandan msh ada gengan air dan krl diatur kec km jam dilokasi'),
(35, 1, '2026-11-25 16:43:33', '@earste, untuk perjalanan KRL dari stasiun Gang Sentiong tujuan Bogor telah beroperasi normal kembali.', 'untuk perjalanan KRL dari stasiun Gang Sentiong tujuan Bogor telah beroperasi normal kembali', NULL, 'untuk perjalanan krl dari stasiun gang sentiong tujuan bogor telah beroperasi normal kembali', '[\"untuk\",\"perjalanan\",\"krl\",\"dari\",\"stasiun\",\"gang\",\"sentiong\",\"tujuan\",\"bogor\",\"telah\",\"beroperasi\",\"normal\",\"kembali\"]', 'perjalanan krl stasiun gang sentiong tujuan bogor beroperasi normal', 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'untuk perjalanan krl dari stasiun gang sentiong tujuan bogor telah beroperasi normal kembali'),
(36, 1, '2026-11-25 16:43:33', '@brickbriks, tidak, KRL dari Depok tujuan Jatinegara tidak berhenti di Pasarsenen tetapi kalau arah sebaliknya berhenti di Pasarsenen.', 'tidak KRL dari Depok tujuan Jatinegara tidak berhenti di Pasarsenen tetapi kalau arah sebaliknya berhenti di Pasarsenen', NULL, 'tidak krl dari depok tujuan jatinegara tidak berhenti di pasarsenen tetapi kalau arah sebaliknya berhenti di pasarsenen', '[\"tidak\",\"krl\",\"dari\",\"depok\",\"tujuan\",\"jatinegara\",\"tidak\",\"berhenti\",\"di\",\"pasarsenen\",\"tetapi\",\"kalau\",\"arah\",\"sebaliknya\",\"berhenti\",\"di\",\"pasarsenen\"]', 'tidak krl depok tujuan jatinegara tidak berhenti pasarsenen arah berhenti pasarsenen', 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'tidak krl dari depok tujuan jatinegara tidak berhenti di pasarsenen tetapi kalau arah sebaliknya berhenti di pasarsenen'),
(37, 1, '2026-11-25 16:43:33', ':D “@GankRasti: ♥ ”@global101fm: #NP : #rasti —cuma coba-coba #TJ #LoveFebruary w/ @RaeynnVarsi &amp; @IndisJhow @WarnerMusicID', 'D cuma coba coba w amp', NULL, 'di cuma coba coba w amp', '[\"di\",\"cuma\",\"coba\",\"coba\",\"w\",\"amp\"]', 'coba coba amp', 'coba coba amp', 'd cuma coba coba w amp'),
(38, 1, '2026-11-25 16:43:33', 'KRL Commuter Line tabrak seorang wanita di Depok http://t.co/89aRY0Hicd', 'KRL Commuter Line tabrak seorang wanita di Depok', NULL, 'krl commuter line tabrak seorang wanita di depok', '[\"krl\",\"commuter\",\"line\",\"tabrak\",\"seorang\",\"wanita\",\"di\",\"depok\"]', 'krl commuter line tabrak wanita depok', 'krl commuter line tabrak wanita depok', 'krl commuter line tabrak seorang wanita di depok'),
(39, 1, '2026-11-25 16:43:33', 'Jln I gusti ngurah rai padat arah klender, depan PMI ada bus antar jemput TNI mogok di jalur TJ, sapa suruh?? (via @Coverbancustom)', 'Jln I gusti ngurah rai padat arah klender depan PMI ada bus antar jemput TNI mogok di jalur TJ sapa suruh via', NULL, 'jalan i gusti ngurah rai padat arah klender depan pmi ada bus antar jemput tni mogok di jalur tj sapa suruh via', '[\"jalan\",\"i\",\"gusti\",\"ngurah\",\"rai\",\"padat\",\"arah\",\"klender\",\"depan\",\"pmi\",\"ada\",\"bus\",\"antar\",\"jemput\",\"tni\",\"mogok\",\"di\",\"jalur\",\"tj\",\"sapa\",\"suruh\",\"via\"]', 'jalan gusti ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'jln i gusti ngurah rai padat arah klender depan pmi ada bus antar jemput tni mogok di jalur tj sapa suruh via'),
(40, 1, '2026-11-25 16:43:33', '@novianaandeyadi, normal, untuk lintas perjalanan KRL Serpong-Tanahabang pp beroperasi normal.', 'normal untuk lintas perjalanan KRL Serpong Tanahabang pp beroperasi normal', NULL, 'normal untuk lintas perjalanan krl serpong tanahabang pp beroperasi normal', '[\"normal\",\"untuk\",\"lintas\",\"perjalanan\",\"krl\",\"serpong\",\"tanahabang\",\"pp\",\"beroperasi\",\"normal\"]', 'normal lintas perjalanan krl serpong tanahabang pp beroperasi normal', 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'normal untuk lintas perjalanan krl serpong tanahabang pp beroperasi normal'),
(41, 1, '2026-11-25 16:43:33', '@acipa_cipa @pericaads, terima kasih atas laporan dari Anda, laporan Anda mengenai rangkaian KRL yg AC tidak berfungsi dengan maksimal #1', 'terima kasih atas laporan dari Anda laporan Anda mengenai rangkaian KRL yg AC tidak berfungsi dengan maksimal', NULL, 'terima kasih atas laporan dari anda laporan anda mengenai rangkaian krl yang ac tidak berfungsi dengan maksimal', '[\"terima\",\"kasih\",\"atas\",\"laporan\",\"dari\",\"anda\",\"laporan\",\"anda\",\"mengenai\",\"rangkaian\",\"krl\",\"yang\",\"ac\",\"tidak\",\"berfungsi\",\"dengan\",\"maksimal\"]', 'terima kasih laporan laporan rangkaian krl ac tidak berfungsi maksimal', 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'terima kasih atas laporan dari anda laporan anda mengenai rangkaian krl yg ac tidak berfungsi dengan maksimal'),
(42, 1, '2026-11-25 16:43:33', '@FSayabana Untuk lintas Bekasi perjalanan Krl normal.', 'Untuk lintas Bekasi perjalanan Krl normal', NULL, 'untuk lintas bekasi perjalanan krl normal', '[\"untuk\",\"lintas\",\"bekasi\",\"perjalanan\",\"krl\",\"normal\"]', 'lintas bekasi perjalanan krl normal', 'lintas bekas rjalan krl normal', 'untuk lintas bekasi perjalanan krl normal'),
(43, 1, '2026-11-25 16:43:33', '@MrIrfan_Surya Tidak ada jadwal Krl pemberangkatan awal Manggarai-Depok  kecuali jika ada Krl yang mengalami keterlambatan dan Potong relasi', 'Tidak ada jadwal Krl pemberangkatan awal Manggarai Depok kecuali jika ada Krl yang mengalami keterlambatan dan Potong relasi', NULL, 'tidak ada jadwal krl pemberangkatan awal manggarai depok kecuali jika ada krl yang mengalami keterlambatan dan potong relasi', '[\"tidak\",\"ada\",\"jadwal\",\"krl\",\"pemberangkatan\",\"awal\",\"manggarai\",\"depok\",\"kecuali\",\"jika\",\"ada\",\"krl\",\"yang\",\"mengalami\",\"keterlambatan\",\"dan\",\"potong\",\"relasi\"]', 'tidak jadwal krl pemberangkatan manggarai depok kecuali krl mengalami keterlambatan potong relasi', 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'tidak ada jadwal krl pemberangkatan awal manggarai depok kecuali jika ada krl yang mengalami keterlambatan dan potong relasi'),
(44, 1, '2026-11-25 16:43:33', '@brickbriks Krl dari Jatinegara-Depok/Bogor berhenti di Pasa Senen.', 'Krl dari Jatinegara Depok Bogor berhenti di Pasa Senen', NULL, 'krl dari jatinegara depok bogor berhenti di pasa senen', '[\"krl\",\"dari\",\"jatinegara\",\"depok\",\"bogor\",\"berhenti\",\"di\",\"pasa\",\"senen\"]', 'krl jatinegara depok bogor berhenti pasa senen', 'krl jatinegara depok bogor hent pasa nen', 'krl dari jatinegara depok bogor berhenti di pasa senen'),
(45, 1, '2026-11-25 16:43:33', '@DaniarAziz Sta Kampung Bandan sudah bisa dilalui Krl.', 'Sta Kampung Bandan sudah bisa dilalui Krl', NULL, 'sta kampung bandan sudah bisa dilalui krl', '[\"sta\",\"kampung\",\"bandan\",\"sudah\",\"bisa\",\"dilalui\",\"krl\"]', 'sta kampung bandan krl', 'sta kampung band krl', 'sta kampung bandan sudah bisa dilalui krl'),
(46, 1, '2026-11-25 16:43:33', '@ichaSwarovski Selesai perbaikan Kawat LAA di sta Kramat, Jam 15.25 perjalanan KRL kembali normal.', 'Selesai perbaikan Kawat LAA di sta Kramat Jam perjalanan KRL kembali normal', NULL, 'selesai perbaikan kawat laa di sta kramat jam perjalanan krl kembali normal', '[\"selesai\",\"perbaikan\",\"kawat\",\"laa\",\"di\",\"sta\",\"kramat\",\"jam\",\"perjalanan\",\"krl\",\"kembali\",\"normal\"]', 'selesai perbaikan kawat laa sta kramat jam perjalanan krl normal', 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'selesai perbaikan kawat laa di sta kramat jam perjalanan krl kembali normal'),
(47, 1, '2026-11-25 16:43:33', '@luvely_3mma Sta Kampung Bandan sudah bisa dilalui Krl.', 'Sta Kampung Bandan sudah bisa dilalui Krl', NULL, 'sta kampung bandan sudah bisa dilalui krl', '[\"sta\",\"kampung\",\"bandan\",\"sudah\",\"bisa\",\"dilalui\",\"krl\"]', 'sta kampung bandan krl', 'sta kampung band krl', 'sta kampung bandan sudah bisa dilalui krl'),
(48, 1, '2026-11-25 16:43:33', '@laladudayev Sta Kampung Bandan sudah bisa dilalui Krl.', 'Sta Kampung Bandan sudah bisa dilalui Krl', NULL, 'sta kampung bandan sudah bisa dilalui krl', '[\"sta\",\"kampung\",\"bandan\",\"sudah\",\"bisa\",\"dilalui\",\"krl\"]', 'sta kampung bandan krl', 'sta kampung band krl', 'sta kampung bandan sudah bisa dilalui krl'),
(49, 1, '2026-11-25 16:43:33', '@lutpinugroho Selesai perbaikan Kawat LAA di sta Kramat, Jam 15.25 perjalanan KRL kembali normal.', 'Selesai perbaikan Kawat LAA di sta Kramat Jam perjalanan KRL kembali normal', NULL, 'selesai perbaikan kawat laa di sta kramat jam perjalanan krl kembali normal', '[\"selesai\",\"perbaikan\",\"kawat\",\"laa\",\"di\",\"sta\",\"kramat\",\"jam\",\"perjalanan\",\"krl\",\"kembali\",\"normal\"]', 'selesai perbaikan kawat laa sta kramat jam perjalanan krl normal', 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'selesai perbaikan kawat laa di sta kramat jam perjalanan krl kembali normal'),
(50, 1, '2026-11-25 16:43:33', '@faizalmunand Selesai perbaikan Kawat LAA di sta Kramat, Jam 15.25 perjalanan KRL kembali normal.', 'Selesai perbaikan Kawat LAA di sta Kramat Jam perjalanan KRL kembali normal', NULL, 'selesai perbaikan kawat laa di sta kramat jam perjalanan krl kembali normal', '[\"selesai\",\"perbaikan\",\"kawat\",\"laa\",\"di\",\"sta\",\"kramat\",\"jam\",\"perjalanan\",\"krl\",\"kembali\",\"normal\"]', 'selesai perbaikan kawat laa sta kramat jam perjalanan krl normal', 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'selesai perbaikan kawat laa di sta kramat jam perjalanan krl kembali normal');


-- --------------------------------------------------------

--
-- Table structure for table `bigrams`
--

CREATE TABLE `bigrams` (
  `id` int(11) NOT NULL,
  `time_slot` int(11) NOT NULL DEFAULT 1,
  `id_twit` int(11) DEFAULT NULL,
  `final_text` text NOT NULL,
  `bigram` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bigrams`
--

INSERT INTO `bigrams` (`id`, `time_slot`, `id_twit`, `final_text`, `bigram`) VALUES
(1, 1, 1, 'tebak sarana krl ganggu', 'tebak sarana'),
(2, 1, 1, 'tebak sarana krl ganggu', 'sarana krl'),
(3, 1, 1, 'tebak sarana krl ganggu', 'krl ganggu'),
(4, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'lamat malam'),
(5, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'malam kak'),
(6, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'kak mohon'),
(7, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'mohon maaf'),
(8, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'maaf tidak'),
(9, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'tidak sedia'),
(10, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'sedia rjalan'),
(11, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rjalan krl'),
(12, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'krl rute'),
(13, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rute ya'),
(14, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'ya rjalan'),
(15, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rjalan rute'),
(16, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rute lemah'),
(17, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'lemah abang'),
(18, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'abang cikarang'),
(19, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'cikarang sedia'),
(20, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'sedia rjalan'),
(21, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rjalan ka'),
(22, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'ka lokal'),
(23, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'lokal commuter'),
(24, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'commuter line'),
(25, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'line walahar'),
(26, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'walahar commuter'),
(27, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'commuter line'),
(28, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'line jatiluhur'),
(29, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'jatiluhur rute'),
(30, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rute lemah'),
(31, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'lemah abang'),
(32, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'abang haurgeulis'),
(33, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'haurgeulis tidak'),
(34, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'tidak sedia'),
(35, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'sedia rjalan'),
(36, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'rjalan ka'),
(37, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'ka langsung'),
(38, 1, 2, 'lamat malam kak mohon maaf tidak sedia rjalan krl rute ya rjalan rute lemah abang cikarang sedia rjalan ka lokal commuter line walahar commuter line jatiluhur rute lemah abang haurgeulis tidak sedia rjalan ka langsung sila', 'langsung sila'),
(39, 1, 3, 'krl turun cikin gondangdia bajaj via', 'krl turun'),
(40, 1, 3, 'krl turun cikin gondangdia bajaj via', 'turun cikin'),
(41, 1, 3, 'krl turun cikin gondangdia bajaj via', 'cikin gondangdia'),
(42, 1, 3, 'krl turun cikin gondangdia bajaj via', 'gondangdia bajaj'),
(43, 1, 3, 'krl turun cikin gondangdia bajaj via', 'bajaj via'),
(44, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'gol vs'),
(45, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'vs gimana'),
(46, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'gimana nih'),
(47, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'nih nasib'),
(48, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'nasib mal'),
(49, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'mal tj'),
(50, 1, 4, 'gol vs gimana nih nasib mal tj huhuhu', 'tj huhuhu'),
(51, 1, 5, 'link jadwal krl', 'link jadwal'),
(52, 1, 5, 'link jadwal krl', 'jadwal krl'),
(53, 1, 6, 'ruas tol cawang tj priok dkelola', 'ruas tol'),
(54, 1, 6, 'ruas tol cawang tj priok dkelola', 'tol cawang'),
(55, 1, 6, 'ruas tol cawang tj priok dkelola', 'cawang tj'),
(56, 1, 6, 'ruas tol cawang tj priok dkelola', 'tj priok'),
(57, 1, 6, 'ruas tol cawang tj priok dkelola', 'priok dkelola'),
(58, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'jadwal krl'),
(59, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'krl jakarta'),
(60, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'jakarta kota'),
(61, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'kota bogor'),
(62, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'bogor sedia'),
(63, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'sedia info'),
(64, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'info lengkap'),
(65, 1, 7, 'jadwal krl jakarta kota bogor sedia info lengkap follow', 'lengkap follow'),
(66, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'lemah abang'),
(67, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'abang ka'),
(68, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'ka lokal'),
(69, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'lokal jakarta'),
(70, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'jakarta kota'),
(71, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'kota wib'),
(72, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'wib bogor'),
(73, 1, 8, 'lemah abang ka lokal jakarta kota wib bogor krl', 'bogor krl'),
(74, 1, 9, 'wib tj duren slip padat padat slip', 'wib tj'),
(75, 1, 9, 'wib tj duren slip padat padat slip', 'tj duren'),
(76, 1, 9, 'wib tj duren slip padat padat slip', 'duren slip'),
(77, 1, 9, 'wib tj duren slip padat padat slip', 'slip padat'),
(78, 1, 9, 'wib tj duren slip padat padat slip', 'padat padat'),
(79, 1, 9, 'wib tj duren slip padat padat slip', 'padat slip'),
(80, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'arah bekas'),
(81, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'bekas manggara'),
(82, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'manggara tidak'),
(83, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'tidak masuk'),
(84, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'masuk jalur'),
(85, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'jalur krl'),
(86, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'krl masuk'),
(87, 1, 10, 'arah bekas manggara tidak masuk jalur krl masuk jalur', 'masuk jalur'),
(88, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'posis angkat'),
(89, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'angkat sta'),
(90, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'sta depok'),
(91, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'depok posis'),
(92, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'posis krl'),
(93, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'krl silah'),
(94, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'silah lihat'),
(95, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'lihat kode'),
(96, 1, 11, 'posis angkat sta depok posis krl silah lihat kode stasiun', 'kode stasiun'),
(97, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'padat tol'),
(98, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'tol jorr'),
(99, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'jorr arah'),
(100, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'arah kp'),
(101, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'kp rambut'),
(102, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'rambut tj'),
(103, 1, 12, 'padat tol jorr arah kp rambut tj priuk', 'tj priuk'),
(104, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'wib nih'),
(105, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'nih kondis'),
(106, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'kondis bus'),
(107, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'bus tj'),
(108, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'tj contra'),
(109, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'contra flow'),
(110, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'flow arah'),
(111, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'arah monas'),
(112, 1, 13, 'wib nih kondis bus tj contra flow arah monas via', 'monas via'),
(113, 1, 14, 'tj priok nen ya tidak banjir via', 'tj priok'),
(114, 1, 14, 'tj priok nen ya tidak banjir via', 'priok nen'),
(115, 1, 14, 'tj priok nen ya tidak banjir via', 'nen ya'),
(116, 1, 14, 'tj priok nen ya tidak banjir via', 'ya tidak'),
(117, 1, 14, 'tj priok nen ya tidak banjir via', 'tidak banjir'),
(118, 1, 14, 'tj priok nen ya tidak banjir via', 'banjir via'),
(119, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'arus lalin'),
(120, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'lalin jal'),
(121, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'jal cacing'),
(122, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'cacing arah'),
(123, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'arah tj'),
(124, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'tj priuk'),
(125, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'priuk rtiga'),
(126, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'rtiga mper'),
(127, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'mper padat'),
(128, 1, 15, 'arus lalin jal cacing arah tj priuk rtiga mper padat foto', 'padat foto'),
(129, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'krl tanah'),
(130, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'tanah abang'),
(131, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'abang jatinegara'),
(132, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'jatinegara tidak'),
(133, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'tidak hent'),
(134, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'hent pasar'),
(135, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'pasar nen'),
(136, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'nen arah'),
(137, 1, 16, 'krl tanah abang jatinegara tidak hent pasar nen arah hent', 'arah hent'),
(138, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'bekas pondok'),
(139, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'pondok ranj'),
(140, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'ranj transit'),
(141, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'transit manggara'),
(142, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'manggara tanah'),
(143, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'tanah abang'),
(144, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'abang krl'),
(145, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'krl operas'),
(146, 1, 17, 'bekas pondok ranj transit manggara tanah abang krl operas normal', 'operas normal'),
(147, 1, 18, 'sta sudirm krl', 'sta sudirm'),
(148, 1, 18, 'sta sudirm krl', 'sudirm krl'),
(149, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'lamat pag'),
(150, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'pag krl'),
(151, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'krl operas'),
(152, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'operas normal'),
(153, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'normal you'),
(154, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'you sta'),
(155, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'sta kampung'),
(156, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'kampung band'),
(157, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'band cepat'),
(158, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'cepat krl'),
(159, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'krl batas'),
(160, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'batas hnya'),
(161, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'hnya jam'),
(162, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'jam dampak'),
(163, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'dampak antri'),
(164, 1, 19, 'lamat pag krl operas normal you sta kampung band cepat krl batas hnya jam dampak antri ka', 'antri ka'),
(165, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'krl rap'),
(166, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'rap banjir'),
(167, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'banjir ahok'),
(168, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'ahok usul'),
(169, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'usul bangun'),
(170, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'bangun jalur'),
(171, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'jalur reta'),
(172, 1, 20, 'krl rap banjir ahok usul bangun jalur reta layang', 'reta layang'),
(173, 1, 21, 'krl lintas rpong operas normal', 'krl lintas'),
(174, 1, 21, 'krl lintas rpong operas normal', 'lintas rpong'),
(175, 1, 21, 'krl lintas rpong operas normal', 'rpong operas'),
(176, 1, 21, 'krl lintas rpong operas normal', 'operas normal'),
(177, 1, 22, 'tidak ndala krl opers normal', 'tidak ndala'),
(178, 1, 22, 'tidak ndala krl opers normal', 'ndala krl'),
(179, 1, 22, 'tidak ndala krl opers normal', 'krl opers'),
(180, 1, 22, 'tidak ndala krl opers normal', 'opers normal'),
(181, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'turun sta'),
(182, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'sta gang'),
(183, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'gang ntiong'),
(184, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'ntiong krl'),
(185, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'krl tuju'),
(186, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'tuju depok'),
(187, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'depok bogor'),
(188, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'bogor hent'),
(189, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'hent sta'),
(190, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'sta ps'),
(191, 1, 23, 'turun sta gang ntiong krl tuju depok bogor hent sta ps nen', 'ps nen'),
(192, 1, 24, 'krl lintas rpong operas normal', 'krl lintas'),
(193, 1, 24, 'krl lintas rpong operas normal', 'lintas rpong'),
(194, 1, 24, 'krl lintas rpong operas normal', 'rpong operas'),
(195, 1, 24, 'krl lintas rpong operas normal', 'operas normal'),
(196, 1, 25, 'silah hubung konfirmas barang tinggal rangkai krl', 'silah hubung'),
(197, 1, 25, 'silah hubung konfirmas barang tinggal rangkai krl', 'hubung konfirmas'),
(198, 1, 25, 'silah hubung konfirmas barang tinggal rangkai krl', 'konfirmas barang'),
(199, 1, 25, 'silah hubung konfirmas barang tinggal rangkai krl', 'barang tinggal'),
(200, 1, 25, 'silah hubung konfirmas barang tinggal rangkai krl', 'tinggal rangkai'),
(201, 1, 25, 'silah hubung konfirmas barang tinggal rangkai krl', 'rangkai krl'),
(202, 1, 26, 'krl paka kmt flazz udah coba', 'krl paka'),
(203, 1, 26, 'krl paka kmt flazz udah coba', 'paka kmt'),
(204, 1, 26, 'krl paka kmt flazz udah coba', 'kmt flazz'),
(205, 1, 26, 'krl paka kmt flazz udah coba', 'flazz udah'),
(206, 1, 26, 'krl paka kmt flazz udah coba', 'udah coba'),
(207, 1, 27, 'silah hubung konfirmas barang tinggal rangkai krl', 'silah hubung'),
(208, 1, 27, 'silah hubung konfirmas barang tinggal rangkai krl', 'hubung konfirmas'),
(209, 1, 27, 'silah hubung konfirmas barang tinggal rangkai krl', 'konfirmas barang'),
(210, 1, 27, 'silah hubung konfirmas barang tinggal rangkai krl', 'barang tinggal'),
(211, 1, 27, 'silah hubung konfirmas barang tinggal rangkai krl', 'tinggal rangkai'),
(212, 1, 27, 'silah hubung konfirmas barang tinggal rangkai krl', 'rangkai krl'),
(213, 1, 28, 'krl tuju jatinegara', 'krl tuju'),
(214, 1, 28, 'krl tuju jatinegara', 'tuju jatinegara'),
(215, 1, 29, 'kampung band arah tanah abang krl operas normal', 'kampung band'),
(216, 1, 29, 'kampung band arah tanah abang krl operas normal', 'band arah'),
(217, 1, 29, 'kampung band arah tanah abang krl operas normal', 'arah tanah'),
(218, 1, 29, 'kampung band arah tanah abang krl operas normal', 'tanah abang'),
(219, 1, 29, 'kampung band arah tanah abang krl operas normal', 'abang krl'),
(220, 1, 29, 'kampung band arah tanah abang krl operas normal', 'krl operas'),
(221, 1, 29, 'kampung band arah tanah abang krl operas normal', 'operas normal'),
(222, 1, 30, 'lintas rpong sore krl operas normal', 'lintas rpong'),
(223, 1, 30, 'lintas rpong sore krl operas normal', 'rpong sore'),
(224, 1, 30, 'lintas rpong sore krl operas normal', 'sore krl'),
(225, 1, 30, 'lintas rpong sore krl operas normal', 'krl operas'),
(226, 1, 30, 'lintas rpong sore krl operas normal', 'operas normal'),
(227, 1, 31, 'krl jakarta kota bogor operas normal', 'krl jakarta'),
(228, 1, 31, 'krl jakarta kota bogor operas normal', 'jakarta kota'),
(229, 1, 31, 'krl jakarta kota bogor operas normal', 'kota bogor'),
(230, 1, 31, 'krl jakarta kota bogor operas normal', 'bogor operas'),
(231, 1, 31, 'krl jakarta kota bogor operas normal', 'operas normal'),
(232, 1, 32, 'tol bandara arah tj priuk padat rayap', 'tol bandara'),
(233, 1, 32, 'tol bandara arah tj priuk padat rayap', 'bandara arah'),
(234, 1, 32, 'tol bandara arah tj priuk padat rayap', 'arah tj'),
(235, 1, 32, 'tol bandara arah tj priuk padat rayap', 'tj priuk'),
(236, 1, 32, 'tol bandara arah tj priuk padat rayap', 'priuk padat'),
(237, 1, 32, 'tol bandara arah tj priuk padat rayap', 'padat rayap'),
(238, 1, 33, 'normal rjalan krl lintas rajawal jatinegara normal', 'normal rjalan'),
(239, 1, 33, 'normal rjalan krl lintas rajawal jatinegara normal', 'rjalan krl'),
(240, 1, 33, 'normal rjalan krl lintas rajawal jatinegara normal', 'krl lintas'),
(241, 1, 33, 'normal rjalan krl lintas rajawal jatinegara normal', 'lintas rajawal'),
(242, 1, 33, 'normal rjalan krl lintas rajawal jatinegara normal', 'rajawal jatinegara'),
(243, 1, 33, 'normal rjalan krl lintas rajawal jatinegara normal', 'jatinegara normal'),
(244, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'rjalan krl'),
(245, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'krl kp'),
(246, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'kp band'),
(247, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'band dur'),
(248, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'dur alam'),
(249, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'alam antri'),
(250, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'antri kp'),
(251, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'kp band'),
(252, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'band msh'),
(253, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'msh geng'),
(254, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'geng air'),
(255, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'air krl'),
(256, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'krl atur'),
(257, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'atur kec'),
(258, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'kec jam'),
(259, 1, 34, 'rjalan krl kp band dur alam antri kp band msh geng air krl atur kec jam lokas', 'jam lokas'),
(260, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'rjalan krl'),
(261, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'krl stasiun'),
(262, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'stasiun gang'),
(263, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'gang ntiong'),
(264, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'ntiong tuju'),
(265, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'tuju bogor'),
(266, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'bogor operas'),
(267, 1, 35, 'rjalan krl stasiun gang ntiong tuju bogor operas normal', 'operas normal'),
(268, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'tidak krl'),
(269, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'krl depok'),
(270, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'depok tuju'),
(271, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'tuju jatinegara'),
(272, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'jatinegara tidak'),
(273, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'tidak hent'),
(274, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'hent pasarsenen'),
(275, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'pasarsenen arah'),
(276, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'arah hent'),
(277, 1, 36, 'tidak krl depok tuju jatinegara tidak hent pasarsenen arah hent pasarsenen', 'hent pasarsenen'),
(278, 1, 37, 'coba coba amp', 'coba coba'),
(279, 1, 37, 'coba coba amp', 'coba amp'),
(280, 1, 38, 'krl commuter line tabrak wanita depok', 'krl commuter'),
(281, 1, 38, 'krl commuter line tabrak wanita depok', 'commuter line'),
(282, 1, 38, 'krl commuter line tabrak wanita depok', 'line tabrak'),
(283, 1, 38, 'krl commuter line tabrak wanita depok', 'tabrak wanita'),
(284, 1, 38, 'krl commuter line tabrak wanita depok', 'wanita depok'),
(285, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'jal gust'),
(286, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'gust ngurah'),
(287, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'ngurah rai'),
(288, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'rai padat'),
(289, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'padat arah'),
(290, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'arah klender'),
(291, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'klender pmi'),
(292, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'pmi bus'),
(293, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'bus jemput'),
(294, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'jemput tni'),
(295, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'tni mogok'),
(296, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'mogok jalur'),
(297, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'jalur tj'),
(298, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'tj sapa'),
(299, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'sapa suruh'),
(300, 1, 39, 'jal gust ngurah rai padat arah klender pmi bus jemput tni mogok jalur tj sapa suruh via', 'suruh via'),
(301, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'normal lintas'),
(302, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'lintas rjalan'),
(303, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'rjalan krl'),
(304, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'krl rpong'),
(305, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'rpong tanahabang'),
(306, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'tanahabang pp'),
(307, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'pp operas'),
(308, 1, 40, 'normal lintas rjalan krl rpong tanahabang pp operas normal', 'operas normal'),
(309, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'ima kasih'),
(310, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'kasih lapor'),
(311, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'lapor lapor'),
(312, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'lapor rangkai'),
(313, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'rangkai krl'),
(314, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'krl ac'),
(315, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'ac tidak'),
(316, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'tidak fungs'),
(317, 1, 41, 'ima kasih lapor lapor rangkai krl ac tidak fungs maksimal', 'fungs maksimal'),
(318, 1, 42, 'lintas bekas rjalan krl normal', 'lintas bekas'),
(319, 1, 42, 'lintas bekas rjalan krl normal', 'bekas rjalan'),
(320, 1, 42, 'lintas bekas rjalan krl normal', 'rjalan krl'),
(321, 1, 42, 'lintas bekas rjalan krl normal', 'krl normal'),
(322, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'tidak jadwal'),
(323, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'jadwal krl'),
(324, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'krl berangkat'),
(325, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'berangkat manggara'),
(326, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'manggara depok'),
(327, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'depok cual'),
(328, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'cual krl'),
(329, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'krl alam'),
(330, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'alam terlambat'),
(331, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'terlambat potong'),
(332, 1, 43, 'tidak jadwal krl berangkat manggara depok cual krl alam terlambat potong relas', 'potong relas'),
(333, 1, 44, 'krl jatinegara depok bogor hent pasa nen', 'krl jatinegara'),
(334, 1, 44, 'krl jatinegara depok bogor hent pasa nen', 'jatinegara depok'),
(335, 1, 44, 'krl jatinegara depok bogor hent pasa nen', 'depok bogor'),
(336, 1, 44, 'krl jatinegara depok bogor hent pasa nen', 'bogor hent'),
(337, 1, 44, 'krl jatinegara depok bogor hent pasa nen', 'hent pasa'),
(338, 1, 44, 'krl jatinegara depok bogor hent pasa nen', 'pasa nen'),
(339, 1, 45, 'sta kampung band krl', 'sta kampung'),
(340, 1, 45, 'sta kampung band krl', 'kampung band'),
(341, 1, 45, 'sta kampung band krl', 'band krl'),
(342, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'lesa rbai'),
(343, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'rbai kawat'),
(344, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'kawat laa'),
(345, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'laa sta'),
(346, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'sta kramat'),
(347, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'kramat jam'),
(348, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'jam rjalan'),
(349, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'rjalan krl'),
(350, 1, 46, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'krl normal'),
(351, 1, 47, 'sta kampung band krl', 'sta kampung'),
(352, 1, 47, 'sta kampung band krl', 'kampung band'),
(353, 1, 47, 'sta kampung band krl', 'band krl'),
(354, 1, 48, 'sta kampung band krl', 'sta kampung'),
(355, 1, 48, 'sta kampung band krl', 'kampung band'),
(356, 1, 48, 'sta kampung band krl', 'band krl'),
(357, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'lesa rbai'),
(358, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'rbai kawat'),
(359, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'kawat laa'),
(360, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'laa sta'),
(361, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'sta kramat'),
(362, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'kramat jam'),
(363, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'jam rjalan'),
(364, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'rjalan krl'),
(365, 1, 49, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'krl normal'),
(366, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'lesa rbai'),
(367, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'rbai kawat'),
(368, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'kawat laa'),
(369, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'laa sta'),
(370, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'sta kramat'),
(371, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'kramat jam'),
(372, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'jam rjalan'),
(373, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'rjalan krl'),
(374, 1, 50, 'lesa rbai kawat laa sta kramat jam rjalan krl normal', 'krl normal');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `twitter`
--
ALTER TABLE `twitter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `twitter_processing`
--
ALTER TABLE `twitter_processing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bigrams`
--
ALTER TABLE `bigrams`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `twitter`
--
ALTER TABLE `twitter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `twitter_processing`
--
ALTER TABLE `twitter_processing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `bigrams`
--
ALTER TABLE `bigrams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=375;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
