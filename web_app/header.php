<?php
date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/ui_helpers.php';

$current_page    = basename($_SERVER['PHP_SELF']);
$judul_halaman   = isset($page_title) ? $page_title : 'Deteksi Trending Topik';
$header_heading  = isset($page_heading) ? $page_heading : $judul_halaman;
$header_crumb    = isset($page_crumb) ? $page_crumb : 'Deteksi Trending Topik';
$active_slot_now = (isset($koneksi) && function_exists('get_current_kaunter')) ? get_current_kaunter($koneksi) : null;

$nav_groups = [
    [
        'title' => 'Ringkasan',
        'items' => [
            ['href' => 'index.php', 'label' => 'Beranda', 'icon' => 'dashboard', 'match' => ['index.php']],
        ],
    ],
    [
        'title' => 'Akuisisi Data',
        'items' => [
            ['href' => 'crawling.php', 'label' => 'Crawling Data', 'icon' => 'crawl', 'match' => ['crawling.php']],
            ['href' => 'upload_mentah.php', 'label' => 'Upload CSV', 'icon' => 'upload', 'match' => ['upload_mentah.php']],
            ['href' => 'data_crawling.php', 'label' => 'Data & Time Slot', 'icon' => 'database', 'match' => ['data_crawling.php']],
        ],
    ],
    [
        'title' => 'Analisis',
        'items' => [
            ['href' => 'preprocessing.php', 'label' => 'Preprocessing', 'icon' => 'sliders', 'match' => ['preprocessing.php']],
            ['href' => 'bngrams.php', 'label' => 'Ekstraksi Bigram', 'icon' => 'layers', 'match' => ['bngrams.php']],
            ['href' => 'perangkingan.php', 'label' => 'Perangkingan', 'icon' => 'trending', 'match' => ['perangkingan.php']],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($judul_halaman, ENT_QUOTES, 'UTF-8'); ?> — Deteksi Trending Topik</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

<aside class="w3-sidebar sidebar" id="appSidebar" aria-label="Menu Utama">
  <div class="sidebar-brand">
    <div class="brand-text">
      <span class="brand-name">Deteksi Trending Topik</span>
    </div>
    <button type="button" class="sidebar-close" onclick="closeSidebar()" aria-label="Tutup menu">
      <?php echo svg_icon('close', 16); ?>
    </button>
  </div>

  <nav class="sidebar-nav">
    <?php foreach ($nav_groups as $group): ?>
      <div class="nav-group">
        <div class="nav-group-title"><?php echo htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="nav-group-list">
          <?php foreach ($group['items'] as $item): ?>
            <?php $is_active = in_array($current_page, $item['match'], true); ?>
            <a href="<?php echo $item['href']; ?>" class="nav-link<?php echo $is_active ? ' active' : ''; ?>" onclick="closeSidebar()">
              <?php echo svg_icon($item['icon'], 16); ?>
              <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-meta">
      <span class="meta-label">Zona Waktu</span>
      <span class="meta-val">Asia/Jakarta</span>
    </div>
    <div class="sidebar-clock tabular-nums" title="Waktu server real-time (WIB)">
      <span class="pulse-dot" aria-hidden="true"></span>
      <span id="liveClockWib"><?php echo date('d M Y · H:i:s'); ?> WIB</span>
    </div>
  </div>
</aside>

<div class="w3-main app-main">
  <header class="topbar">
    <div class="topbar-left">
      <button type="button" class="menu-toggle" onclick="openSidebar()" aria-label="Buka menu">
        <?php echo svg_icon('menu', 18); ?>
      </button>
      <div class="topbar-titles">
        <div class="topbar-breadcrumb">
          <span><?php echo htmlspecialchars($header_crumb, ENT_QUOTES, 'UTF-8'); ?></span>
          <span>/</span>
          <span class="crumb-current"><?php echo htmlspecialchars($header_heading, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <h1 class="topbar-title"><?php echo htmlspecialchars($header_heading, ENT_QUOTES, 'UTF-8'); ?></h1>
      </div>
    </div>

    <?php if ($active_slot_now !== null): ?>
      <div class="topbar-right">
        <div class="slot-pill tabular-nums">
          <?php echo svg_icon('layers', 14); ?>
          <span>Slot #<?php echo (int)$active_slot_now; ?></span>
        </div>
      </div>
    <?php endif; ?>
  </header>

  <main class="container animate-page-in">
