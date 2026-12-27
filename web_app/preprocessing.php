<?php
set_time_limit(0);
ini_set('memory_limit', '512M');
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

function load_slang_dict(): array
{
    $dict = [];
    $path = realpath(__DIR__ . '/../kamus/Kamus_Slang.tsv');
    if ($path && file_exists($path)) {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $parts = explode("\t", $line);
            if (count($parts) >= 2) {
                $k = strtolower(trim($parts[0]));
                $v = strtolower(trim($parts[1]));
                if ($k !== '') {
                    $dict[$k] = $v;
                }
            }
        }
    }
    return $dict;
}

function load_stopwords(): array
{
    $sw = ['yang', 'di', 'ke', 'dari', 'ini', 'itu', 'dengan', 'untuk', 'pada', 'adalah', 'sebagai', 'dan', 'atau', 'juga', 'akan', 'bisa', 'ada', 'saat', 'nya', 'yg', 'dg', 'rt'];
    $path = realpath(__DIR__ . '/../kamus/Daftar_Stopword.tsv');
    if ($path && file_exists($path)) {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $w = strtolower(trim($line));
            if ($w !== '' && !in_array($w, ['tidak', 'bukan', 'belum', 'kurang', 'jangan'], true)) {
                $sw[] = $w;
            }
        }
    }
    return array_flip(array_unique($sw));
}

function run_preprocessing_pipeline(string $raw_text, array $slang_dict, array $stop_map): array
{
    $cleaned = preg_replace('/http\S+|www\S+|https\S+/i', '', $raw_text);
    $cleaned = preg_replace('/@\w+|#\w+/', '', $cleaned);
    $cleaned = preg_replace('/[^a-zA-Z\s]/', ' ', $cleaned);
    $cleaned = trim(preg_replace('/\s+/', ' ', $cleaned));

    $case_folded = strtolower($cleaned);

    $words_cf   = ($case_folded !== '') ? explode(' ', $case_folded) : [];
    $norm_words = [];
    foreach ($words_cf as $w) {
        $w = preg_replace('/(.)\1{2,}/', '$1', $w);
        $norm_words[] = $slang_dict[$w] ?? $w;
    }
    $normalized = trim(preg_replace('/\s+/', ' ', implode(' ', $norm_words)));

    $tokens    = ($normalized !== '') ? array_values(array_filter(explode(' ', $normalized))) : [];
    $tokenized = json_encode($tokens);

    $filtered = [];
    foreach ($tokens as $t) {
        if (!isset($stop_map[$t]) && strlen($t) > 1) {
            $filtered[] = $t;
        }
    }
    $stopword_removed = implode(' ', $filtered);

    $stemmed_arr = [];
    foreach ($filtered as $w) {
        $s = preg_replace('/^(meng|meny|men|mem|me|peng|peny|pen|pem|pe|ber|per|ter|di|ke|se)/', '', $w);
        $s = preg_replace('/(kan|an|i|lah|kah|nya)$/', '', $s);
        $stemmed_arr[] = (strlen($s) >= 3) ? $s : $w;
    }
    $stemmed = implode(' ', $stemmed_arr);

    return [
        'cleaned'          => $cleaned,
        'case_folded'      => $case_folded,
        'normalized'       => $normalized,
        'tokenized'        => $tokenized,
        'stopword_removed' => $stopword_removed,
        'stemmed'          => $stemmed,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_slot'])) {
    $target_slot      = (int)$_POST['target_slot'];
    $replace_existing = isset($_POST['replace_existing']);

    $where_src = ($target_slot > 0) ? "WHERE time_slot = $target_slot" : "";
    if ($replace_existing) {
        if ($target_slot > 0) {
            mysqli_query($koneksi, "DELETE FROM twitter_processing WHERE time_slot = $target_slot");
        } else {
            mysqli_query($koneksi, "TRUNCATE TABLE twitter_processing");
        }
    }

    $src_q      = mysqli_query($koneksi, "SELECT time_slot, waktu, isi_twit FROM twitter $where_src ORDER BY id ASC");
    $slang_dict = load_slang_dict();
    $stop_map   = load_stopwords();

    $sukses = 0;
    if ($src_q) {
        while ($r = mysqli_fetch_assoc($src_q)) {
            $res      = run_preprocessing_pipeline($r['isi_twit'], $slang_dict, $stop_map);
            $ts_val   = (int)$r['time_slot'];
            $waktu_db = mysqli_real_escape_string($koneksi, $r['waktu'] ?? date('Y-m-d H:i:s'));
            $twit_db  = mysqli_real_escape_string($koneksi, $r['isi_twit']);
            $c_clean  = mysqli_real_escape_string($koneksi, $res['cleaned']);
            $c_case   = mysqli_real_escape_string($koneksi, $res['case_folded']);
            $c_norm   = mysqli_real_escape_string($koneksi, $res['normalized']);
            $c_tok    = mysqli_real_escape_string($koneksi, $res['tokenized']);
            $c_stop   = mysqli_real_escape_string($koneksi, $res['stopword_removed']);
            $c_stem   = mysqli_real_escape_string($koneksi, $res['stemmed']);

            $sql = "INSERT INTO twitter_processing (time_slot, waktu, isi_twit, cleaned, case_folded, normalized, tokenized, stopword_removed, stemmed)
                    VALUES ('$ts_val', '$waktu_db', '$twit_db', '$c_clean', '$c_case', '$c_norm', '$c_tok', '$c_stop', '$c_stem')";
            if (mysqli_query($koneksi, $sql)) {
                $sukses++;
            }
        }
    }

    $label_slot = ($target_slot > 0) ? "Slot #$target_slot" : "Semua Slot";
    if ($sukses > 0) {
        set_flash('flash_prep', 'success', "Preprocessing selesai untuk <strong>$label_slot</strong>. Sebanyak <strong>$sukses data</strong> disimpan ke tabel <code>twitter_processing</code>.");
    } else {
        set_flash('flash_prep', 'error', "Tidak ada data mentah pada <strong>$label_slot</strong> untuk diproses.");
    }
    $redir_slot = ($target_slot > 0) ? "?slot=$target_slot" : "";
    header("Location: preprocessing.php" . $redir_slot);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_proc'])) {
    if (isset($_FILES['file_csv']) && $_FILES['file_csv']['error'] === UPLOAD_ERR_OK && $_FILES['file_csv']['size'] > 0) {
        $file   = fopen($_FILES['file_csv']['tmp_name'], "r");
        $header = fgetcsv($file, 10000, ",");
        $vslot  = get_current_kaunter($koneksi);
        if ($vslot <= 0) {
            $vslot = update_and_get_kaunter($koneksi);
        }
        $waktu_skrg = date('Y-m-d H:i:s');
        $sukses     = 0;

        $has_created = ($header && in_array(strtolower(trim($header[0])), ['created_at', 'waktu'], true));
        $offset_col  = $has_created ? 1 : 0;

        while (($col = fgetcsv($file, 10000, ",")) !== false) {
            $isi_twit = mysqli_real_escape_string($koneksi, $col[$offset_col] ?? '');
            if ($isi_twit === '') {
                continue;
            }
            $cleaned  = mysqli_real_escape_string($koneksi, $col[$offset_col + 1] ?? '');
            $casefold = mysqli_real_escape_string($koneksi, $col[$offset_col + 2] ?? '');
            $norm     = mysqli_real_escape_string($koneksi, $col[$offset_col + 3] ?? '');
            $tok      = mysqli_real_escape_string($koneksi, $col[$offset_col + 4] ?? '');
            $stop     = mysqli_real_escape_string($koneksi, $col[$offset_col + 5] ?? '');
            $stem     = mysqli_real_escape_string($koneksi, $col[$offset_col + 6] ?? '');

            $sql = "INSERT INTO twitter_processing (time_slot, waktu, isi_twit, cleaned, case_folded, normalized, tokenized, stopword_removed, stemmed)
                    VALUES ('$vslot', '$waktu_skrg', '$isi_twit', '$cleaned', '$casefold', '$norm', '$tok', '$stop', '$stem')";
            if (mysqli_query($koneksi, $sql)) {
                $sukses++;
            }
        }
        fclose($file);
        set_flash('flash_prep', 'success', "Berhasil mengunggah <strong>$sukses data</strong> hasil preprocessing ke <strong>Slot #$vslot</strong>.");
    } else {
        set_flash('flash_prep', 'error', 'File CSV tidak valid atau kosong.');
    }
    header("Location: preprocessing.php");
    exit();
}

$pesan = render_flash('flash_prep');

$slot_selected = isset($_GET['slot']) ? (int)$_GET['slot'] : 0;
$cari          = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit         = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
if (!in_array($limit, [10, 25, 50, 100], true)) {
    $limit = 10;
}
$page   = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$where_parts = [];
if ($slot_selected > 0) {
    $where_parts[] = "time_slot = $slot_selected";
}
if ($cari !== '') {
    $cari_esc = mysqli_real_escape_string($koneksi, $cari);
    $where_parts[] = "(isi_twit LIKE '%$cari_esc%' OR stemmed LIKE '%$cari_esc%' OR stopword_removed LIKE '%$cari_esc%')";
}
$where_p = count($where_parts) > 0 ? "WHERE " . implode(" AND ", $where_parts) : "";

$total_rows  = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM twitter_processing $where_p"))['total'];
$total_pages = max(1, (int)ceil($total_rows / $limit));
if ($page > $total_pages) {
    $page   = $total_pages;
    $offset = ($page - 1) * $limit;
}

$data_proc   = mysqli_query($koneksi, "SELECT * FROM twitter_processing $where_p ORDER BY id DESC LIMIT $limit OFFSET $offset");
$slots_avail = mysqli_query($koneksi, "SELECT time_slot, COUNT(*) AS jml FROM twitter GROUP BY time_slot ORDER BY time_slot ASC");
$slots_proc  = mysqli_query($koneksi, "SELECT time_slot, COUNT(*) AS jml FROM twitter_processing GROUP BY time_slot ORDER BY time_slot ASC");

$page_title   = "Preprocessing";
$page_heading = "Preprocessing Teks";
$page_crumb   = "Analisis BN-Grams";
include __DIR__ . '/header.php';
?>

<?php echo $pesan; ?>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('sliders', 16); ?> Pipeline Preprocessing Data</h2>
      <p class="card-subtitle">Cleaning, case folding, normalisasi slang, tokenisasi, stopword removal, dan stemming dasar.</p>
    </div>
  </div>

  <form method="POST">
    <div class="form-grid form-grid-2">
      <div class="form-field">
        <label class="field-label" for="target_slot">Pilih Time Slot Data Mentah</label>
        <select id="target_slot" name="target_slot">
          <option value="0">Semua Time Slot</option>
          <?php if ($slots_avail): ?>
            <?php while ($s = mysqli_fetch_assoc($slots_avail)): ?>
              <?php $sn = (int)$s['time_slot']; ?>
              <option value="<?php echo $sn; ?>" <?php echo ($slot_selected === $sn) ? 'selected' : ''; ?>>
                Slot #<?php echo $sn; ?> (<?php echo (int)$s['jml']; ?> data)
              </option>
            <?php endwhile; ?>
          <?php endif; ?>
        </select>
      </div>

      <div class="form-field form-field-end">
        <label class="checkbox-label">
          <input type="checkbox" name="replace_existing" checked>
          <span>Timpa hasil preprocessing lama pada slot terpilih</span>
        </label>
      </div>
    </div>

    <div class="btn-group">
      <button type="submit" name="proses_slot" class="btn btn-primary">
        <?php echo svg_icon('play', 14); ?>
        <span>Jalankan Preprocessing</span>
      </button>
    </div>
  </form>

  <div class="card-divider">
    <form method="POST" enctype="multipart/form-data" class="toolbar-inline">
      <label class="toolbar-label" for="file_proc">Upload CSV Preprocessing (Opsional)</label>
      <input type="file" id="file_proc" name="file_csv" accept=".csv" required class="file-inline-input">
      <button type="submit" name="upload_proc" class="btn btn-outline btn-sm">
        <?php echo svg_icon('upload', 13); ?>
        <span>Upload CSV</span>
      </button>
    </form>
  </div>
</section>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('database', 16); ?> Hasil Preprocessing</h2>
      <p class="card-subtitle">Rincian setiap tahap pemrosesan teks di tabel <code>twitter_processing</code>.</p>
    </div>
  </div>

  <form method="GET" class="table-toolbar">
    <div class="toolbar-inline">
      <label class="toolbar-label" for="filter_slot">Time Slot</label>
      <select id="filter_slot" name="slot" onchange="this.form.submit()">
        <option value="0">Semua Slot</option>
        <?php if ($slots_proc): ?>
          <?php while ($sp = mysqli_fetch_assoc($slots_proc)): ?>
            <?php $spn = (int)$sp['time_slot']; ?>
            <option value="<?php echo $spn; ?>" <?php echo ($slot_selected === $spn) ? 'selected' : ''; ?>>
              Slot #<?php echo $spn; ?> (<?php echo (int)$sp['jml']; ?> data)
            </option>
          <?php endwhile; ?>
        <?php endif; ?>
      </select>

      <label class="toolbar-label" for="limit_p">Tampilkan</label>
      <select id="limit_p" name="limit" onchange="this.form.submit()">
        <?php foreach ([10, 25, 50, 100] as $opt): ?>
          <option value="<?php echo $opt; ?>" <?php echo ($limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="toolbar-inline">
      <div class="search-input-wrap">
        <?php echo svg_icon('search', 14); ?>
        <input type="text" name="q" placeholder="Cari teks atau hasil stem..." value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">
        <?php echo svg_icon('search', 13); ?><span>Cari</span>
      </button>
      <?php if ($slot_selected > 0 || $cari !== ''): ?>
        <a href="preprocessing.php" class="btn btn-outline btn-sm">
          <?php echo svg_icon('reset', 13); ?><span>Reset</span>
        </a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th class="col-no">No</th>
          <th class="col-slot">Slot</th>
          <th>Isi Twit</th>
          <th>Cleaned</th>
          <th>Case Folding</th>
          <th>Normalized</th>
          <th>Tokenized</th>
          <th>Stopword Removed</th>
          <th>Stemmed</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($data_proc && mysqli_num_rows($data_proc) > 0): ?>
          <?php $no = $offset + 1; ?>
          <?php while ($row = mysqli_fetch_assoc($data_proc)): ?>
            <tr>
              <td class="tabular-nums text-muted"><?php echo $no++; ?></td>
              <td class="tabular-nums"><span class="badge">Slot #<?php echo (int)$row['time_slot']; ?></span></td>
              <td><?php echo htmlspecialchars($row['isi_twit'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['cleaned'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['case_folded'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['normalized'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['tokenized'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['stopword_removed'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="fw-semibold"><?php echo htmlspecialchars($row['stemmed'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <?php echo render_empty_row(9, 'Belum ada data preprocessing', 'Pilih Time Slot data mentah di atas dan klik Jalankan Preprocessing.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php echo render_pagination($page, $total_pages, $total_rows, $limit, $offset, "slot=$slot_selected&limit=$limit&q=" . urlencode($cari), 'data'); ?>
</section>

<?php include __DIR__ . '/footer.php'; ?>
