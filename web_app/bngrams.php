<?php
set_time_limit(0);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

function clean_raw_for_bigram($text): string
{
    $clean = preg_replace('/http\S+|www\S+|https\S+/i', ' ', (string)$text);
    $clean = preg_replace('/@\w+/', ' ', $clean);
    $clean = str_replace('#', ' ', $clean);
    $clean = preg_replace('/[^a-zA-Z0-9\s]/', ' ', $clean);
    return strtolower(trim(preg_replace('/\s+/', ' ', $clean)));
}

function extract_bigrams($text): array
{
    $clean = strtolower(trim(preg_replace('/[^a-zA-Z0-9\s]/', ' ', (string)$text)));
    $words = array_values(array_filter(explode(' ', $clean)));
    $count = count($words);
    if ($count < 2) {
        return [];
    }
    $bigrams = [];
    for ($i = 0; $i <= $count - 2; $i++) {
        $bigrams[] = $words[$i] . ' ' . $words[$i + 1];
    }
    return $bigrams;
}

function get_all_available_slots($koneksi): array
{
    $map = [];
    $q_raw = mysqli_query($koneksi, "SELECT time_slot, COUNT(*) AS jml FROM twitter GROUP BY time_slot");
    if ($q_raw) {
        while ($r = mysqli_fetch_assoc($q_raw)) {
            $sn = (int)$r['time_slot'];
            $map[$sn]['raw'] = (int)$r['jml'];
            if (!isset($map[$sn]['proc'])) {
                $map[$sn]['proc'] = 0;
            }
        }
    }
    $q_proc = mysqli_query($koneksi, "SELECT time_slot, COUNT(*) AS jml FROM twitter_processing GROUP BY time_slot");
    if ($q_proc) {
        while ($r = mysqli_fetch_assoc($q_proc)) {
            $sn = (int)$r['time_slot'];
            $map[$sn]['proc'] = (int)$r['jml'];
            if (!isset($map[$sn]['raw'])) {
                $map[$sn]['raw'] = 0;
            }
        }
    }
    ksort($map);
    return $map;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_bigram'])) {
    $target_slot     = isset($_POST['target_slot']) ? (int)$_POST['target_slot'] : 0;
    $sumber_kolom    = $_POST['sumber_kolom'] ?? 'auto';
    $allowed_sources = ['auto', 'raw', 'stemmed', 'stopword_removed', 'normalized', 'case_folded'];
    if (!in_array($sumber_kolom, $allowed_sources, true)) {
        $sumber_kolom = 'auto';
    }

    if ($target_slot > 0) {
        mysqli_query($koneksi, "DELETE FROM bigrams WHERE time_slot = $target_slot");
        $slots_to_process = [$target_slot];
    } else {
        mysqli_query($koneksi, "TRUNCATE TABLE bigrams");
        $slot_map_all     = get_all_available_slots($koneksi);
        $slots_to_process = array_keys($slot_map_all);
    }

    $total_doc     = 0;
    $total_bg      = 0;
    $doc_from_proc = 0;
    $doc_from_raw  = 0;

    foreach ($slots_to_process as $sn) {
        $sn           = (int)$sn;
        $cek_proc_row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM twitter_processing WHERE time_slot = $sn"));
        $has_proc     = ((int)($cek_proc_row['jml'] ?? 0) > 0);

        $use_proc_table = ($sumber_kolom !== 'raw' && $has_proc);

        if ($use_proc_table) {
            $q_src = mysqli_query($koneksi, "SELECT id, time_slot, isi_twit, stemmed, stopword_removed, normalized, case_folded FROM twitter_processing WHERE time_slot = $sn ORDER BY id ASC");
            if ($q_src) {
                while ($row = mysqli_fetch_assoc($q_src)) {
                    $ts_val  = (int)$row['time_slot'];
                    $id_twit = (int)$row['id'];

                    if ($sumber_kolom === 'auto') {
                        $final_text = trim($row['stemmed'] ?? '');
                        if ($final_text === '') $final_text = trim($row['stopword_removed'] ?? '');
                        if ($final_text === '') $final_text = trim($row['normalized'] ?? '');
                        if ($final_text === '') $final_text = trim($row['case_folded'] ?? '');
                        if ($final_text === '') $final_text = clean_raw_for_bigram($row['isi_twit'] ?? '');
                    } else {
                        $final_text = trim($row[$sumber_kolom] ?? '');
                        if ($final_text === '') $final_text = trim($row['stemmed'] ?? '');
                        if ($final_text === '') $final_text = clean_raw_for_bigram($row['isi_twit'] ?? '');
                    }

                    if ($final_text === '') {
                        continue;
                    }

                    $list_bigram = extract_bigrams($final_text);
                    if (count($list_bigram) > 0) {
                        $total_doc++;
                        $doc_from_proc++;
                        $final_esc = mysqli_real_escape_string($koneksi, $final_text);
                        foreach ($list_bigram as $bg) {
                            $bg_esc  = mysqli_real_escape_string($koneksi, $bg);
                            $sql_ins = "INSERT INTO bigrams (time_slot, id_twit, final_text, bigram)
                                        VALUES ('$ts_val', '$id_twit', '$final_esc', '$bg_esc')";
                            if (mysqli_query($koneksi, $sql_ins)) {
                                $total_bg++;
                            }
                        }
                    }
                }
            }
        } else {
            $q_raw_src = mysqli_query($koneksi, "SELECT id, time_slot, isi_twit FROM twitter WHERE time_slot = $sn ORDER BY id ASC");
            if ($q_raw_src) {
                while ($row = mysqli_fetch_assoc($q_raw_src)) {
                    $ts_val     = (int)$row['time_slot'];
                    $id_twit    = (int)$row['id'];
                    $final_text = clean_raw_for_bigram($row['isi_twit'] ?? '');

                    if ($final_text === '') {
                        continue;
                    }

                    $list_bigram = extract_bigrams($final_text);
                    if (count($list_bigram) > 0) {
                        $total_doc++;
                        $doc_from_raw++;
                        $final_esc = mysqli_real_escape_string($koneksi, $final_text);
                        foreach ($list_bigram as $bg) {
                            $bg_esc  = mysqli_real_escape_string($koneksi, $bg);
                            $sql_ins = "INSERT INTO bigrams (time_slot, id_twit, final_text, bigram)
                                        VALUES ('$ts_val', '$id_twit', '$final_esc', '$bg_esc')";
                            if (mysqli_query($koneksi, $sql_ins)) {
                                $total_bg++;
                            }
                        }
                    }
                }
            }
        }
    }

    $label_slot = ($target_slot > 0) ? "Slot #$target_slot" : "Semua Slot";
    $label_sumber_map = [
        'auto'             => 'Otomatis',
        'raw'              => 'Teks Mentah',
        'stemmed'          => 'Stemmed Hasil Akhir',
        'stopword_removed' => 'Stopword Removal',
        'normalized'       => 'Normalisasi',
        'case_folded'      => 'Case Folding',
    ];
    $label_sumber = $label_sumber_map[$sumber_kolom] ?? $sumber_kolom;

    if ($total_doc === 0) {
        set_flash('flash_bg', 'error', "Tidak ada data dokumen pada <strong>$label_slot</strong> yang dapat diekstrak menjadi Bigram. Pastikan Anda sudah melakukan Crawling atau Upload CSV.");
    } else {
        $rincian_sumber = [];
        if ($doc_from_proc > 0) $rincian_sumber[] = "<strong>$doc_from_proc dokumen</strong> dari hasil preprocessing";
        if ($doc_from_raw > 0)  $rincian_sumber[] = "<strong>$doc_from_raw dokumen</strong> langsung dari teks mentah";
        $teks_rincian = implode(" dan ", $rincian_sumber);

        set_flash('flash_bg', 'success', "Ekstraksi <strong>Bigram</strong> selesai untuk <strong>$label_slot</strong> (Mode: <strong>$label_sumber</strong>). Total: <strong>$total_bg bigram</strong> dari <strong>$total_doc dokumen</strong> ($teks_rincian).");
    }

    $redir_slot = ($target_slot > 0) ? "?slot=$target_slot" : "";
    header("Location: bngrams.php" . $redir_slot);
    exit();
}

$pesan = render_flash('flash_bg');

$slot_filter = isset($_GET['slot']) ? (int)$_GET['slot'] : 0;
$cari        = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit       = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
if (!in_array($limit, [10, 25, 50, 100], true)) {
    $limit = 10;
}

$page   = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$where = [];
if ($slot_filter > 0) {
    $where[] = "time_slot = $slot_filter";
}
if ($cari !== '') {
    $cari_esc = mysqli_real_escape_string($koneksi, $cari);
    $where[]  = "(bigram LIKE '%$cari_esc%' OR final_text LIKE '%$cari_esc%')";
}
$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$stat_all_row       = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total_bg, COUNT(DISTINCT bigram) AS unik_bg, COUNT(DISTINCT CONCAT(time_slot, ':', COALESCE(id_twit, id))) AS total_dok FROM bigrams"));
$total_bigram_semua = (int)($stat_all_row['total_bg'] ?? 0);
$total_bigram_unik  = (int)($stat_all_row['unik_bg'] ?? 0);
$total_dok_semua    = (int)($stat_all_row['total_dok'] ?? 0);

$stat_filtered_row   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total_bg, COUNT(DISTINCT bigram) AS unik_bg FROM bigrams $where_sql"));
$total_bigram_filter = (int)($stat_filtered_row['total_bg'] ?? 0);

$slot_bg_breakdown = [];
$q_breakdown       = mysqli_query($koneksi, "SELECT time_slot, COUNT(*) AS jml_bg, COUNT(DISTINCT COALESCE(id_twit, id)) AS jml_dok FROM bigrams GROUP BY time_slot ORDER BY time_slot ASC");
if ($q_breakdown) {
    while ($rb = mysqli_fetch_assoc($q_breakdown)) {
        $slot_bg_breakdown[] = [
            'slot' => (int)$rb['time_slot'],
            'bg'   => (int)$rb['jml_bg'],
            'dok'  => (int)$rb['jml_dok'],
        ];
    }
}

$df_map = [];
$res_df = mysqli_query($koneksi, "SELECT time_slot, bigram, COUNT(DISTINCT COALESCE(id_twit, id)) AS df_tweet FROM bigrams GROUP BY time_slot, bigram");
if ($res_df) {
    while ($r = mysqli_fetch_assoc($res_df)) {
        $df_map[(int)$r['time_slot']][$r['bigram']] = (int)$r['df_tweet'];
    }
}

$count_sql = "SELECT COUNT(*) AS total FROM (
                SELECT COALESCE(id_twit, 0) AS doc_key, time_slot, final_text
                FROM bigrams
                $where_sql
                GROUP BY COALESCE(id_twit, 0), time_slot, final_text
              ) AS sub_docs";
$total_rows  = (int)mysqli_fetch_assoc(mysqli_query($koneksi, $count_sql))['total'];
$total_pages = max(1, (int)ceil($total_rows / $limit));
if ($page > $total_pages) {
    $page   = $total_pages;
    $offset = ($page - 1) * $limit;
}

$group_sql = "SELECT MIN(id) AS min_id, time_slot, id_twit, final_text,
                     GROUP_CONCAT(bigram ORDER BY id ASC SEPARATOR '|||') AS daftar_bigram_raw
              FROM bigrams
              $where_sql
              GROUP BY COALESCE(id_twit, 0), time_slot, final_text
              ORDER BY min_id ASC
              LIMIT $limit OFFSET $offset";
$data_bg = mysqli_query($koneksi, $group_sql);

$all_slots_map = get_all_available_slots($koneksi);
$slots_bg      = mysqli_query($koneksi, "SELECT time_slot, COUNT(DISTINCT COALESCE(id_twit, id)) AS jml_dok, COUNT(*) AS jml_bg FROM bigrams GROUP BY time_slot ORDER BY time_slot ASC");

$page_title   = "Ekstraksi Bigram";
$page_heading = "Ekstraksi Bigram";
$page_crumb   = "Analisis BN-Grams";
include __DIR__ . '/header.php';
?>

<?php echo $pesan; ?>

<div class="stats-grid">
  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Total Bigram</span>
      <span class="stat-icon"><?php echo svg_icon('layers', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo number_format($total_bigram_semua, 0, ',', '.'); ?><span class="stat-unit">bigram</span></div>
    <p class="stat-note">Keseluruhan bigram tersimpan</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Bigram Unik</span>
      <span class="stat-icon"><?php echo svg_icon('hash', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo number_format($total_bigram_unik, 0, ',', '.'); ?><span class="stat-unit">istilah</span></div>
    <p class="stat-note">Kandidat frasa berbeda</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Dokumen Diproses</span>
      <span class="stat-icon"><?php echo svg_icon('file', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo number_format($total_dok_semua, 0, ',', '.'); ?><span class="stat-unit">twit</span></div>
    <p class="stat-note">Dokumen sumber bigram</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Slot Tersedia</span>
      <span class="stat-icon"><?php echo svg_icon('database', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo count($all_slots_map); ?><span class="stat-unit">slot</span></div>
    <p class="stat-note">Siap diekstrak dari SQL</p>
  </div>
</div>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('layers', 16); ?> Proses Ekstraksi N-Grams (Bigram)</h2>
      <p class="card-subtitle">Ekstrak pasangan 2 kata berurutan dari hasil preprocessing ataupun langsung dari teks mentah.</p>
    </div>
  </div>

  <form method="POST">
    <div class="form-grid">
      <div class="form-field">
        <label class="field-label" for="target_slot">Pilih Time Slot</label>
        <select id="target_slot" name="target_slot">
          <option value="0">Semua Time Slot (<?php echo count($all_slots_map); ?> slot tersedia)</option>
          <?php foreach ($all_slots_map as $sn => $info): ?>
            <?php
              $raw_c  = $info['raw'] ?? 0;
              $proc_c = $info['proc'] ?? 0;
              if ($proc_c > 0 && $raw_c > 0) {
                  $ket = "$raw_c mentah, $proc_c preprocessing";
              } elseif ($proc_c > 0) {
                  $ket = "$proc_c hasil preprocessing";
              } else {
                  $ket = "$raw_c data mentah";
              }
            ?>
            <option value="<?php echo $sn; ?>" <?php echo ($slot_filter === $sn) ? 'selected' : ''; ?>>
              Slot #<?php echo $sn; ?> (<?php echo $ket; ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-field">
        <label class="field-label" for="sumber_kolom">Sumber Teks Ekstraksi</label>
        <select id="sumber_kolom" name="sumber_kolom">
          <option value="auto" selected>Otomatis</option>
          <option value="raw">Teks Mentah</option>
          <option value="stemmed">Stemmed</option>
          <option value="stopword_removed">Stopword Removal</option>
          <option value="normalized">Normalisasi</option>
          <option value="case_folded">Case Folding</option>
        </select>
      </div>

      <div class="form-field">
        <label class="field-label" for="jenis_ngram">Jenis N-Gram</label>
        <input type="text" id="jenis_ngram" value="Bigram (2 Kata)" readonly>
      </div>
    </div>

    <div class="btn-group">
      <button type="submit" name="proses_bigram" class="btn btn-primary">
        <?php echo svg_icon('play', 14); ?>
        <span>Proses &amp; Simpan Bigram</span>
      </button>
    </div>
  </form>

  <?php if (count($slot_bg_breakdown) > 0): ?>
    <div class="info-strip">
      <span class="info-strip-title"><?php echo svg_icon('info', 14); ?> Rincian per Time Slot:</span>
      <?php foreach ($slot_bg_breakdown as $sb_item): ?>
        <span class="badge tabular-nums">Slot #<?php echo $sb_item['slot']; ?>: <?php echo $sb_item['bg']; ?> bigram (<?php echo $sb_item['dok']; ?> twit)</span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('database', 16); ?> Hasil Ekstraksi Bigram</h2>
      <p class="card-subtitle">Daftar dokumen, himpunan bigram, dan document frequency (<code>df</code>) di tabel <code>bigrams</code>.</p>
    </div>
  </div>

  <form method="GET" class="table-toolbar">
    <div class="toolbar-inline">
      <label class="toolbar-label" for="slot">Time Slot</label>
      <select id="slot" name="slot" onchange="this.form.submit()">
        <option value="0">Semua Slot (<?php echo $total_bigram_semua; ?> bigram)</option>
        <?php if ($slots_bg): ?>
          <?php while ($sb = mysqli_fetch_assoc($slots_bg)): ?>
            <?php $s_num = (int)$sb['time_slot']; ?>
            <option value="<?php echo $s_num; ?>" <?php echo ($slot_filter === $s_num) ? 'selected' : ''; ?>>
              Slot #<?php echo $s_num; ?> (<?php echo (int)$sb['jml_dok']; ?> twit / <?php echo (int)$sb['jml_bg']; ?> bigram)
            </option>
          <?php endwhile; ?>
        <?php endif; ?>
      </select>

      <label class="toolbar-label" for="limit">Tampilkan</label>
      <select id="limit" name="limit" onchange="this.form.submit()">
        <?php foreach ([10, 25, 50, 100] as $opt): ?>
          <option value="<?php echo $opt; ?>" <?php echo ($limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="toolbar-inline">
      <div class="search-input-wrap">
        <?php echo svg_icon('search', 14); ?>
        <input type="text" name="q" placeholder="Cari bigram atau teks..." value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">
        <?php echo svg_icon('search', 13); ?><span>Cari</span>
      </button>
      <?php if ($slot_filter > 0 || $cari !== ''): ?>
        <a href="bngrams.php" class="btn btn-outline btn-sm">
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
          <th class="col-slot">Time Slot</th>
          <th>Tweet (final_text)</th>
          <th>Bigrams</th>
          <th class="col-score">Jumlah</th>
          <th class="col-df">df (Jumlah Tweet)</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($data_bg && mysqli_num_rows($data_bg) > 0): ?>
          <?php $no = $offset + 1; ?>
          <?php while ($row = mysqli_fetch_assoc($data_bg)): ?>
            <?php
              $ts       = (int)$row['time_slot'];
              $bg_items = array_values(array_filter(explode('|||', $row['daftar_bigram_raw'] ?? ''), function ($v) {
                  return trim($v) !== '';
              }));
              $jml_bg_row = count($bg_items);
              $bg_display = implode(', ', $bg_items);

              $df_lines = [];
              $seen_bg  = [];
              foreach ($bg_items as $bg_term) {
                  if (isset($seen_bg[$bg_term])) {
                      continue;
                  }
                  $seen_bg[$bg_term] = true;
                  $df_val            = $df_map[$ts][$bg_term] ?? 1;
                  $df_lines[]        = htmlspecialchars($bg_term, ENT_QUOTES, 'UTF-8') . ' : <strong class="tabular-nums">' . $df_val . '</strong>';
              }
            ?>
            <tr>
              <td class="tabular-nums text-muted"><?php echo $no++; ?></td>
              <td class="tabular-nums"><span class="badge badge-solid">Slot #<?php echo $ts; ?></span></td>
              <td><?php echo htmlspecialchars($row['final_text'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="fw-semibold">{<?php echo htmlspecialchars($bg_display, ENT_QUOTES, 'UTF-8'); ?>}</td>
              <td class="tabular-nums"><span class="badge"><?php echo $jml_bg_row; ?> bigram</span></td>
              <td class="df-list"><?php echo implode('<br>', $df_lines); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <?php echo render_empty_row(6, 'Belum ada data bigram', 'Pilih Time Slot di atas lalu klik Proses & Simpan Bigram.'); ?>
        <?php endif; ?>
      </tbody>
      <?php if ($total_bigram_filter > 0): ?>
        <tfoot>
          <tr>
            <td colspan="4" class="text-right">Total Bigram (<?php echo ($slot_filter > 0) ? "Slot #$slot_filter" : "Filter Aktif"; ?>):</td>
            <td class="tabular-nums"><span class="badge badge-solid"><?php echo $total_bigram_filter; ?> bigram</span></td>
            <td class="tabular-nums text-muted">Total Keseluruhan: <strong><?php echo $total_bigram_semua; ?> bigram</strong></td>
          </tr>
        </tfoot>
      <?php endif; ?>
    </table>
  </div>

  <?php
  $extra_bg = ' (<strong>' . $total_bigram_filter . '</strong> bigram)';
  echo render_pagination($page, $total_pages, $total_rows, $limit, $offset, "slot=$slot_filter&limit=$limit&q=" . urlencode($cari), 'dokumen', $extra_bg);
  ?>
</section>

<?php include __DIR__ . '/footer.php'; ?>
