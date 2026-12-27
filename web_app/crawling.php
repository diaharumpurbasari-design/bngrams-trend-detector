<?php
set_time_limit(0);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crawl'])) {
    $filename_raw = trim($_POST['filename'] ?? '');
    if ($filename_raw === '') {
        $filename_raw = 'hasil_crawl_' . date('Ymd_His');
    }
    if (!preg_match('/\.csv$/i', $filename_raw)) {
        $filename_raw .= '.csv';
    }
    $filename_safe = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $filename_raw);
    $keyword  = trim($_POST['keyword'] ?? '');
    $limit    = max(1, min(1000, (int)($_POST['limit'] ?? 50)));
    $since    = trim($_POST['since'] ?? '');
    $until    = trim($_POST['until'] ?? '');
    $token    = trim($_POST['auth_token'] ?? '');

    $crawl_dir = realpath(__DIR__ . '/../data/hasil_crawl');
    if (!$crawl_dir) {
        $crawl_dir = __DIR__ . '/uploads';
        if (!is_dir($crawl_dir)) {
            mkdir($crawl_dir, 0777, true);
        }
    }
    $csv_output = $crawl_dir . DIRECTORY_SEPARATOR . $filename_safe;

    $vupdate        = update_and_get_kaunter($koneksi);
    $waktu_crawling = date('Y-m-d H:i:s');
    $sukses         = 0;
    $mode_info      = '';

    $crawled_from_tool = false;
    if ($token !== '' && $keyword !== '') {
        $search_query = $keyword;
        if ($since !== '') $search_query .= " since:" . $since;
        if ($until !== '') $search_query .= " until:" . $until;
        $search_query .= " lang:id";

        $cmd = 'npx -y tweet-harvest@2.6.1 -o ' . escapeshellarg($csv_output)
             . ' -s ' . escapeshellarg($search_query)
             . ' --tab LATEST -l ' . (int)$limit
             . ' --token ' . escapeshellarg($token) . ' 2>&1';
        @shell_exec($cmd);

        if (file_exists($csv_output) && filesize($csv_output) > 0) {
            $crawled_from_tool = true;
            $mode_info = "tweet-harvest";
        }
    }

    if ($crawled_from_tool) {
        $fh = fopen($csv_output, 'r');
        $header = fgetcsv($fh, 10000, ',');
        $idx_text = 3;
        if ($header) {
            foreach ($header as $i => $col) {
                $c = strtolower(trim($col));
                if (in_array($c, ['full_text', 'isi_twit', 'text', 'tweet'], true)) {
                    $idx_text = $i;
                }
            }
        }
        while (($row = fgetcsv($fh, 10000, ',')) !== false) {
            $teks = trim($row[$idx_text] ?? '');
            if ($teks !== '') {
                $twit_db = mysqli_real_escape_string($koneksi, $teks);
                mysqli_query($koneksi, "INSERT INTO twitter (time_slot, waktu, isi_twit) VALUES ('$vupdate', '$waktu_crawling', '$twit_db')");
                $sukses++;
            }
        }
        fclose($fh);
    } else {
        $source_csv = realpath(__DIR__ . '/../data/TransportasiPublik.csv');
        $kandidat = [];
        $matched_kw = false;

        if ($source_csv && file_exists($source_csv)) {
            $fh = fopen($source_csv, 'r');
            $header = fgetcsv($fh, 10000, ',');
            $idx_text = 3;
            if ($header) {
                foreach ($header as $i => $col) {
                    if (in_array(strtolower(trim($col)), ['full_text', 'isi_twit', 'text'], true)) {
                        $idx_text = $i;
                    }
                }
            }
            $kw_lower = strtolower($keyword);
            $semua = [];
            while (($row = fgetcsv($fh, 10000, ',')) !== false) {
                $t = trim($row[$idx_text] ?? '');
                if ($t !== '') {
                    $semua[] = $t;
                    if ($kw_lower !== '' && strpos(strtolower($t), $kw_lower) !== false) {
                        $kandidat[] = $t;
                    }
                }
            }
            fclose($fh);

            if (count($kandidat) > 0) {
                $matched_kw = true;
            } else {
                $kandidat = $semua;
            }
        }

        if (count($kandidat) === 0) {
            $kandidat = [
                "Layanan transportasi publik KRL dan Transjakarta hari ini terpantau padat.",
                "Perlu peningkatan armada bus pengumpan agar waktu tunggu lebih singkat.",
                "Integrasi tarif antarmoda memudahkan mobilitas warga setiap hari."
            ];
        }

        $out_fh = fopen($csv_output, 'w');
        fputcsv($out_fh, ['created_at', 'full_text']);

        $ambil = array_slice($kandidat, 0, $limit);
        foreach ($ambil as $teks) {
            fputcsv($out_fh, [$waktu_crawling, $teks]);
            $twit_db = mysqli_real_escape_string($koneksi, $teks);
            mysqli_query($koneksi, "INSERT INTO twitter (time_slot, waktu, isi_twit) VALUES ('$vupdate', '$waktu_crawling', '$twit_db')");
            $sukses++;
        }
        fclose($out_fh);

        if ($token === '') {
            $mode_info = $matched_kw
                ? "Dataset Lokal — cocok keyword"
                : "Dataset Lokal — sampel umum";
        } else {
            $mode_info = "Fallback Dataset Lokal";
        }
    }

    set_flash(
        'flash_crawling',
        'success',
        'Crawling selesai (<strong>' . htmlspecialchars($mode_info, ENT_QUOTES, 'UTF-8') . '</strong>). Sebanyak <strong>' . $sukses . ' data</strong> disimpan ke file <code>' . htmlspecialchars($filename_safe, ENT_QUOTES, 'UTF-8') . '</code> dan tabel <code>twitter</code> pada <strong>Time Slot #' . $vupdate . '</strong> (' . $waktu_crawling . ').'
    );
    header("Location: crawling.php");
    exit();
}

$pesan = render_flash('flash_crawling');
$kaunter_now = get_current_kaunter($koneksi);
$recent = mysqli_query($koneksi, "SELECT * FROM twitter ORDER BY id DESC LIMIT 10");

$page_title   = "Crawling Data";
$page_heading = "Crawling Data Topik";
$page_crumb   = "Akuisisi Data";
include __DIR__ . '/header.php';
?>

<?php echo $pesan; ?>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('crawl', 16); ?> Tarik Data Topik</h2>
      <p class="card-subtitle">Simpan hasil crawling ke file CSV dan masukkan ke batch Time Slot baru.</p>
    </div>
    <span class="badge badge-solid tabular-nums">Slot Terakhir #<?php echo $kaunter_now; ?></span>
  </div>

  <form method="POST">
    <div class="form-grid">
      <div class="form-field">
        <label class="field-label" for="filename">Nama File CSV</label>
        <input type="text" id="filename" name="filename" placeholder="contoh: transportasi.csv" required>
      </div>
      <div class="form-field">
        <label class="field-label" for="keyword">Keyword Pencarian</label>
        <input type="text" id="keyword" name="keyword" placeholder="contoh: transportasi" required>
      </div>
      <div class="form-field">
        <label class="field-label" for="limit">Limit Data (1–1000)</label>
        <input type="number" id="limit" name="limit" value="50" min="1" max="1000" required>
      </div>
      <div class="form-field">
        <label class="field-label" for="since">Tanggal Mulai (Opsional)</label>
        <input type="date" id="since" name="since">
      </div>
      <div class="form-field">
        <label class="field-label" for="until">Tanggal Selesai (Opsional)</label>
        <input type="date" id="until" name="until">
      </div>
      <div class="form-field">
        <label class="field-label" for="auth_token">Auth Token X (Opsional)</label>
        <input type="text" id="auth_token" name="auth_token" placeholder="Kosongkan untuk mode dataset lokal">
      </div>
    </div>

    <div class="btn-group">
      <button type="submit" name="crawl" class="btn btn-primary">
        <?php echo svg_icon('play', 14); ?>
        <span>Tarik Data &amp; Simpan</span>
      </button>
    </div>
  </form>
</section>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('database', 16); ?> 10 Data Terbaru di Tabel <code>twitter</code></h2>
      <p class="card-subtitle">Pratinjau entri terbaru yang berhasil masuk ke database.</p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th class="col-id">ID</th>
          <th class="col-slot">Time Slot</th>
          <th class="col-time">Waktu Crawling</th>
          <th>Isi Twit (full_text)</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recent && mysqli_num_rows($recent) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($recent)): ?>
            <tr>
              <td class="tabular-nums text-muted"><?php echo (int)$row['id']; ?></td>
              <td class="tabular-nums"><span class="badge">Slot #<?php echo (int)$row['time_slot']; ?></span></td>
              <td class="tabular-nums text-muted"><?php echo htmlspecialchars($row['waktu'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['isi_twit'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <?php echo render_empty_row(4, 'Belum ada data di tabel twitter', 'Jalankan formulir crawling di atas untuk menarik data pertama.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
