<?php
set_time_limit(0);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    if (isset($_FILES['file_csv']) && $_FILES['file_csv']['error'] === UPLOAD_ERR_OK && $_FILES['file_csv']['size'] > 0) {
        $tmp_name   = $_FILES['file_csv']['tmp_name'];
        $first_line = file_get_contents($tmp_name, false, null, 0, 1024);
        $delimiter  = (substr_count($first_line, ';') > substr_count($first_line, ',')) ? ';' : ',';

        $file   = fopen($tmp_name, "r");
        $header = fgetcsv($file, 10000, $delimiter);

        $idx_twit = -1;
        if ($header) {
            foreach ($header as $i => $col) {
                $c = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $col)));
                if (in_array($c, ['full_text', 'isi_twit', 'tweet', 'text', 'review'], true)) {
                    $idx_twit = $i;
                }
            }
        }
        if ($idx_twit === -1) {
            $idx_twit = ($header && count($header) > 1) ? 1 : 0;
        }

        $baris_valid = [];
        while (($col = fgetcsv($file, 10000, $delimiter)) !== false) {
            $teks = trim($col[$idx_twit] ?? '');
            if ($teks !== '' && !is_numeric($teks)) {
                $baris_valid[] = $teks;
            }
        }
        fclose($file);

        if (count($baris_valid) > 0) {
            $vupdate      = update_and_get_kaunter($koneksi);
            $waktu_upload = date('Y-m-d H:i:s');
            $sukses       = 0;

            foreach ($baris_valid as $teks) {
                $twit_db = mysqli_real_escape_string($koneksi, $teks);
                $q = "INSERT INTO twitter (time_slot, waktu, isi_twit) VALUES ('$vupdate', '$waktu_upload', '$twit_db')";
                if (mysqli_query($koneksi, $q)) {
                    $sukses++;
                }
            }

            set_flash(
                'flash_upload_mentah',
                'success',
                'Berhasil mengunggah <strong>' . $sukses . ' data</strong> ke tabel <code>twitter</code> pada <strong>Time Slot #' . $vupdate . '</strong> (' . $waktu_upload . ').'
            );
        } else {
            set_flash('flash_upload_mentah', 'error', 'Tidak ada baris teks valid yang ditemukan di dalam file CSV.');
        }
    } else {
        set_flash('flash_upload_mentah', 'error', 'File CSV tidak valid atau kosong.');
    }

    header("Location: upload_mentah.php");
    exit();
}

$pesan       = render_flash('flash_upload_mentah');
$kaunter_now = get_current_kaunter($koneksi);
$recent      = mysqli_query($koneksi, "SELECT * FROM twitter ORDER BY id DESC LIMIT 10");

$page_title   = "Upload CSV Mentah";
$page_heading = "Upload CSV Mentah";
$page_crumb   = "Akuisisi Data";
include __DIR__ . '/header.php';
?>

<?php echo $pesan; ?>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('upload', 16); ?> Unggah File CSV Mentah</h2>
      <p class="card-subtitle">Unggah file CSV berisi data tweet untuk disimpan ke Time Slot baru.</p>
    </div>
    <span class="badge badge-solid tabular-nums">Slot Terakhir #<?php echo $kaunter_now; ?></span>
  </div>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-grid form-grid-2">
      <div class="form-field">
        <label class="field-label" for="file_csv">Pilih File CSV</label>
        <input type="file" id="file_csv" name="file_csv" accept=".csv" required>
      </div>
    </div>

    <div class="btn-group">
      <button type="submit" name="upload" class="btn btn-primary">
        <?php echo svg_icon('upload', 14); ?>
        <span>Upload &amp; Simpan</span>
      </button>
    </div>
  </form>
</section>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('database', 16); ?> 10 Data Terbaru di Tabel <code>twitter</code></h2>
      <p class="card-subtitle">Menampilkan 10 baris data mentah terakhir yang masuk ke database.</p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th class="col-id">ID</th>
          <th class="col-slot">Time Slot</th>
          <th class="col-time">Waktu Upload</th>
          <th>Isi Twit</th>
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
          <?php echo render_empty_row(4, 'Belum ada data tersimpan', 'Unggah file CSV di atas untuk mengisi tabel twitter.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
