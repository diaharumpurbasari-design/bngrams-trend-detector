<?php
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "trendingtopik";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
mysqli_query($koneksi, "SET time_zone = '+07:00'");

function ensure_column($koneksi, $table, $column, $definition) {
    $res = mysqli_query($koneksi, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    if ($res && mysqli_num_rows($res) === 0) {
        mysqli_query($koneksi, "ALTER TABLE `$table` ADD COLUMN `$column` $definition");
    }
}

function init_schema($koneksi) {
    // 1. Tabel kaunter
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `kaunter` (
        `kaunter` INT(11) NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $cek_k = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM `kaunter`");
    if ($cek_k && ($r = mysqli_fetch_assoc($cek_k)) && (int)$r['jml'] === 0) {
        mysqli_query($koneksi, "INSERT INTO `kaunter` (`kaunter`) VALUES (0)");
    }

    // 2. Tabel twitter
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `twitter` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `time_slot` INT(11) NOT NULL DEFAULT 1,
        `waktu` DATETIME DEFAULT NULL,
        `isi_twit` TEXT NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    ensure_column($koneksi, 'twitter', 'time_slot', "INT(11) NOT NULL DEFAULT 1 AFTER `id`");
    ensure_column($koneksi, 'twitter', 'waktu', "DATETIME DEFAULT NULL");
    ensure_column($koneksi, 'twitter', 'isi_twit', "TEXT NOT NULL");

    // 3. Tabel twitter_processing
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `twitter_processing` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `time_slot` INT(11) NOT NULL DEFAULT 1,
        `waktu` DATETIME DEFAULT NULL,
        `isi_twit` TEXT NOT NULL,
        `cleaned` TEXT DEFAULT NULL,
        `case_folded` TEXT DEFAULT NULL,
        `normalized` TEXT DEFAULT NULL,
        `tokenized` TEXT DEFAULT NULL,
        `stopword_removed` TEXT DEFAULT NULL,
        `stemmed` TEXT DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    ensure_column($koneksi, 'twitter_processing', 'time_slot', "INT(11) NOT NULL DEFAULT 1 AFTER `id`");
    ensure_column($koneksi, 'twitter_processing', 'waktu', "DATETIME DEFAULT NULL");
    ensure_column($koneksi, 'twitter_processing', 'isi_twit', "TEXT NOT NULL");
    ensure_column($koneksi, 'twitter_processing', 'cleaned', "TEXT DEFAULT NULL");
    ensure_column($koneksi, 'twitter_processing', 'case_folded', "TEXT DEFAULT NULL");
    ensure_column($koneksi, 'twitter_processing', 'normalized', "TEXT DEFAULT NULL");
    ensure_column($koneksi, 'twitter_processing', 'tokenized', "TEXT DEFAULT NULL");
    ensure_column($koneksi, 'twitter_processing', 'stopword_removed', "TEXT DEFAULT NULL");
    ensure_column($koneksi, 'twitter_processing', 'stemmed', "TEXT DEFAULT NULL");

    $cek_old_cf = mysqli_query($koneksi, "SHOW COLUMNS FROM `twitter_processing` LIKE 'case_folding'");
    if ($cek_old_cf && mysqli_num_rows($cek_old_cf) > 0) {
        mysqli_query($koneksi, "UPDATE `twitter_processing` SET `case_folded` = `case_folding` WHERE (`case_folded` IS NULL OR `case_folded` = '') AND `case_folding` IS NOT NULL");
    }

    // 4. Tabel bigrams (hasil ekstraksi Bigram dari teks preprocessing)
    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `bigrams` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `time_slot` INT(11) NOT NULL DEFAULT 1,
        `id_twit` INT(11) DEFAULT NULL,
        `final_text` TEXT NOT NULL,
        `bigram` VARCHAR(255) NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}
init_schema($koneksi);

function get_current_kaunter($koneksi) {
    $result = mysqli_query($koneksi, "SELECT kaunter FROM kaunter LIMIT 1");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return (int)$row['kaunter'];
    }
    return 0;
}

function update_and_get_kaunter($koneksi) {
    $result = mysqli_query($koneksi, "SELECT kaunter FROM kaunter LIMIT 1");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        $vkaunter = (int)$row['kaunter'];
        $vupdate  = $vkaunter + 1;
        mysqli_query($koneksi, "UPDATE kaunter SET kaunter = '$vupdate' WHERE kaunter = '$vkaunter'");
        return $vupdate;
    } else {
        mysqli_query($koneksi, "INSERT INTO kaunter (kaunter) VALUES (1)");
        return 1;
    }
}

function update_and_get_counter($koneksi) {
    return update_and_get_kaunter($koneksi);
}

function get_next_time_slot($koneksi) {
    return update_and_get_kaunter($koneksi);
}
?>
