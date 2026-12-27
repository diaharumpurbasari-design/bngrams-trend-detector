<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_db'])) {
    mysqli_query($koneksi, "TRUNCATE TABLE twitter");
    mysqli_query($koneksi, "TRUNCATE TABLE twitter_processing");
    mysqli_query($koneksi, "TRUNCATE TABLE bigrams");
    mysqli_query($koneksi, "TRUNCATE TABLE kaunter");
    mysqli_query($koneksi, "INSERT INTO kaunter (kaunter) VALUES (0)");
    set_flash('flash_index', 'success', 'Database berhasil dikosongkan dan Time Slot di-reset ke <strong>Slot #0</strong>.');
    header("Location: index.php");
    exit();
}

$pesan = render_flash('flash_index');

$kaunter_now = get_current_kaunter($koneksi);
$jml_mentah  = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM twitter"))['total'];
$jml_proc    = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM twitter_processing"))['total'];
$jml_bigram  = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM bigrams"))['total'];

$slot_summary = mysqli_query($koneksi, "
    SELECT s.time_slot,
           COALESCE(t.jml_mentah, 0) AS jml_mentah,
           COALESCE(p.jml_proc, 0) AS jml_proc,
           COALESCE(b.jml_bg, 0) AS jml_bg,
           COALESCE(t.waktu_awal, p.waktu_awal, '-') AS waktu_awal
    FROM (
        SELECT time_slot FROM twitter
        UNION
        SELECT time_slot FROM twitter_processing
        UNION
        SELECT time_slot FROM bigrams
    ) AS s
    LEFT JOIN (
        SELECT time_slot, COUNT(*) AS jml_mentah, MIN(waktu) AS waktu_awal FROM twitter GROUP BY time_slot
    ) AS t ON s.time_slot = t.time_slot
    LEFT JOIN (
        SELECT time_slot, COUNT(*) AS jml_proc, MIN(waktu) AS waktu_awal FROM twitter_processing GROUP BY time_slot
    ) AS p ON s.time_slot = p.time_slot
    LEFT JOIN (
        SELECT time_slot, COUNT(*) AS jml_bg FROM bigrams GROUP BY time_slot
    ) AS b ON s.time_slot = b.time_slot
    ORDER BY s.time_slot DESC
");

$page_title   = "Beranda";
$page_heading = "Beranda";
$page_crumb   = "Ringkasan";
include __DIR__ . '/header.php';
?>

<?php echo $pesan; ?>

<div class="stats-grid">
  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Time Slot Terakhir</span>
      <span class="stat-icon"><?php echo svg_icon('clock', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums">Slot #<?php echo $kaunter_now; ?></div>
    <p class="stat-note">Penomoran batch data aktif</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Data Mentah</span>
      <span class="stat-icon"><?php echo svg_icon('database', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo number_format($jml_mentah, 0, ',', '.'); ?><span class="stat-unit">twit</span></div>
    <p class="stat-note">Tersimpan di tabel twitter</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Data Preprocessing</span>
      <span class="stat-icon"><?php echo svg_icon('sliders', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo number_format($jml_proc, 0, ',', '.'); ?><span class="stat-unit">baris</span></div>
    <p class="stat-note">Hasil pembersihan &amp; stemming</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Total Bigram</span>
      <span class="stat-icon"><?php echo svg_icon('layers', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo number_format($jml_bigram, 0, ',', '.'); ?><span class="stat-unit">bigram</span></div>
    <p class="stat-note">Ekstraksi pasangan 2 kata</p>
  </div>
</div>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('layers', 16); ?> Ringkasan per Time Slot</h2>
      <p class="card-subtitle">Status kelengkapan data pada setiap Time Slot serta akses cepat ke tahapan analisis.</p>
    </div>
    <form method="POST" onsubmit="return confirm('Kosongkan seluruh data dan reset Time Slot ke 0?');">
      <button type="submit" name="reset_db" class="btn btn-danger btn-sm">
        <?php echo svg_icon('trash', 14); ?>
        <span>Reset Database</span>
      </button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th class="col-slot">Time Slot</th>
          <th class="col-time">Waktu Crawling / Upload</th>
          <th>Status Data</th>
          <th class="col-actions">Aksi Cepat</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($slot_summary && mysqli_num_rows($slot_summary) > 0): ?>
          <?php while ($s = mysqli_fetch_assoc($slot_summary)): ?>
            <?php $sn = (int)$s['time_slot']; ?>
            <tr>
              <td class="tabular-nums"><span class="badge badge-solid">Slot #<?php echo $sn; ?></span></td>
              <td class="tabular-nums text-muted"><?php echo htmlspecialchars($s['waktu_awal'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td>
                <div class="badge-row">
                  <span class="badge tabular-nums"><?php echo (int)$s['jml_mentah']; ?> mentah</span>
                  <span class="badge tabular-nums"><?php echo (int)$s['jml_proc']; ?> preprocessing</span>
                  <span class="badge badge-outline tabular-nums"><?php echo (int)$s['jml_bg']; ?> bigram</span>
                </div>
              </td>
              <td>
                <div class="btn-row-nowrap">
                  <a href="data_crawling.php?slot=<?php echo $sn; ?>" class="btn btn-outline btn-sm">
                    <?php echo svg_icon('eye', 13); ?><span>Lihat</span>
                  </a>
                  <a href="preprocessing.php?slot=<?php echo $sn; ?>" class="btn btn-secondary btn-sm">
                    <?php echo svg_icon('sliders', 13); ?><span>Preprocessing</span>
                  </a>
                  <a href="bngrams.php?slot=<?php echo $sn; ?>" class="btn btn-primary btn-sm">
                    <?php echo svg_icon('layers', 13); ?><span>Bigram</span>
                  </a>
                  <?php if ((int)$s['jml_bg'] > 0): ?>
                    <a href="perangkingan.php?slot=<?php echo $sn; ?>&amp;hitung=1" class="btn btn-outline btn-sm">
                      <?php echo svg_icon('trending', 13); ?><span>Ranking</span>
                    </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <?php echo render_empty_row(4, 'Belum ada data tersimpan', 'Mulai dengan Crawling Data atau Upload CSV untuk membuat Time Slot pertama.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
