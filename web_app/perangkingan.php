<?php
set_time_limit(0);
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

/**
 * Format angka skor seperti modul PDF (tanpa angka nol di belakang koma, misal 4,50 -> 4,5 dan 3,00 -> 3).
 */
function format_skor_pdf(float $val): string
{
    $s = number_format($val, 2, ',', '.');
    if (strpos($s, ',') !== false) {
        $s = rtrim(rtrim($s, '0'), ',');
    }
    return $s;
}

/**
 * Deteksi entitas Orang (PER), Lokasi (LOC), dan Organisasi (ORG) untuk bobot 1,5
 * sesuai Persamaan 3.1/3.2 pada modul PDF (menggunakan NER Cahya Wirawan: cahya/bert-base-indonesian-NER).
 */
function run_ner_cahya_wirawan(array $texts): array
{
    $clean_texts = [];
    foreach ($texts as $t) {
        $t = trim((string)$t);
        if ($t !== '') {
            $clean_texts[] = $t;
        }
    }
    $clean_texts = array_values(array_unique($clean_texts));

    if (count($clean_texts) === 0) {
        return ['boost_tokens' => []];
    }

    $cache_key  = md5('ner_cahya_bert_v3_' . json_encode($clean_texts));
    $cache_file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ner_cahya_' . $cache_key . '.json';
    if (file_exists($cache_file) && filesize($cache_file) > 0) {
        $cached = json_decode(file_get_contents($cache_file), true);
        if (is_array($cached) && !empty($cached['boost_tokens'])) {
            return $cached;
        }
    }

    $py_script = realpath(__DIR__ . '/../python/ner_cahya.py');
    if ($py_script && file_exists($py_script) && function_exists('shell_exec')) {
        $in_file  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ner_in_' . $cache_key . '.json';
        $out_file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ner_out_' . $cache_key . '.json';
        file_put_contents($in_file, json_encode(['texts' => $clean_texts], JSON_UNESCAPED_UNICODE));

        $py_bins = ['python', 'python3', 'py'];
        foreach ($py_bins as $bin) {
            $cmd = $bin . ' ' . escapeshellarg($py_script)
                 . ' --input ' . escapeshellarg($in_file)
                 . ' --output ' . escapeshellarg($out_file) . ' 2>&1';
            @shell_exec($cmd);
            if (file_exists($out_file) && filesize($out_file) > 0) {
                $parsed = json_decode(file_get_contents($out_file), true);
                @unlink($in_file);
                @unlink($out_file);
                if (is_array($parsed) && !empty($parsed['boost_tokens'])) {
                    file_put_contents($cache_file, json_encode($parsed, JSON_UNESCAPED_UNICODE));
                    return $parsed;
                }
            }
        }
        @unlink($in_file);
        @unlink($out_file);
    }

    $vocab = [
        'PER' => ['ahok', 'jokowi', 'joko', 'widodo', 'basuki', 'tjahaja', 'purnama', 'prabowo', 'subianto', 'gibran', 'anies', 'baswedan', 'ganjar', 'pranowo', 'mahfud', 'erick', 'thohir', 'luhut', 'ridwan', 'kamil', 'heru', 'budi'],
        'LOC' => ['natuna', 'jakarta', 'bogor', 'depok', 'tangerang', 'bekasi', 'jabodetabek', 'manggarai', 'slipi', 'jorr', 'sudirman', 'thamrin', 'bandung', 'surabaya', 'medan', 'makassar', 'semarang', 'yogyakarta', 'bali', 'papua', 'kalimantan', 'sumatera', 'sulawesi', 'jawa', 'indonesia', 'cakung', 'cikarang', 'serpong', 'bintaro', 'kuningan', 'senayan', 'gambir', 'senen', 'jatinegara'],
        'ORG' => ['tni', 'polri', 'krl', 'commuter', 'commuterline', 'kai', 'transjakarta', 'tj', 'mrt', 'lrt', 'pemprov', 'dki', 'kemenhub', 'kementerian', 'pemerintah', 'dpr', 'dprd', 'kpk', 'bmkg', 'bnpb', 'pertamina', 'pln', 'telkom', 'garuda', 'damri', 'gojek', 'grab', 'dishub', 'bptj'],
    ];
    $per_triggers = ['pak', 'bu', 'bapak', 'ibu', 'presiden', 'gubernur', 'menteri', 'wagub', 'walikota', 'bupati'];
    $loc_triggers = ['di', 'ke', 'dari', 'stasiun', 'halte', 'tol', 'jalan', 'jl', 'wilayah', 'kota', 'kabupaten', 'provinsi'];
    $org_triggers = ['pt', 'cv', 'kementerian', 'kemen', 'pemprov', 'pemkot', 'dinas', 'badan', 'lembaga', 'komisi'];

    $boost_map = [];
    foreach ($clean_texts as $txt) {
        $norm = strtolower(trim(preg_replace('/[^a-zA-Z0-9\s]/', ' ', $txt)));
        $toks = array_values(array_filter(explode(' ', $norm)));
        $cnt  = count($toks);
        for ($i = 0; $i < $cnt; $i++) {
            $w = $toks[$i];
            foreach ($vocab as $list) {
                if (in_array($w, $list, true)) {
                    $boost_map[$w] = true;
                }
            }
            if ($i > 0 && strlen($w) >= 3) {
                $prev = $toks[$i - 1];
                if (in_array($prev, $per_triggers, true) || in_array($prev, $loc_triggers, true) || in_array($prev, $org_triggers, true)) {
                    $boost_map[$w] = true;
                }
            }
        }
    }

    $res = ['boost_tokens' => array_keys($boost_map)];
    file_put_contents($cache_file, json_encode($res, JSON_UNESCAPED_UNICODE));
    return $res;
}

$slots   = [];
$q_slots = mysqli_query($koneksi, "SELECT DISTINCT time_slot FROM bigrams ORDER BY time_slot ASC");
if ($q_slots) {
    while ($r = mysqli_fetch_assoc($q_slots)) {
        $slots[] = (int)$r['time_slot'];
    }
}

$total_slots   = count($slots);
$selected_slot = isset($_GET['slot']) ? (int)$_GET['slot'] : 0;
if ($selected_slot > 0 && !in_array($selected_slot, $slots, true)) {
    $selected_slot = ($total_slots > 0) ? end($slots) : 0;
}

// Tabel hasil hanya dihitung dan ditampilkan setelah tombol Hitung Perangkingan diklik
$sudah_hitung = isset($_GET['hitung']) && $_GET['hitung'] === '1';

$cari  = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 25;
if (!in_array($limit, [10, 25, 50, 100], true)) {
    $limit = 25;
}
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$ranking_list      = [];
$topic_clusters    = [];
$total_bigram_rows = 0;
$max_score_val     = 0.0;
$max_score_term    = '-';
$paged_ranking     = [];
$total_rows        = 0;
$total_pages       = 1;
$offset            = 0;

if ($sudah_hitung && $total_slots > 0) {
    $slot_ranges = [];
    $q_time      = mysqli_query($koneksi, "
        SELECT time_slot, MIN(waktu) AS w_min, MAX(waktu) AS w_max
        FROM (
            SELECT time_slot, waktu FROM twitter WHERE waktu IS NOT NULL AND waktu <> ''
            UNION ALL
            SELECT time_slot, waktu FROM twitter_processing WHERE waktu IS NOT NULL AND waktu <> ''
        ) AS w
        GROUP BY time_slot
    ");
    if ($q_time) {
        while ($rt = mysqli_fetch_assoc($q_time)) {
            $ts  = (int)$rt['time_slot'];
            $min = trim((string)$rt['w_min']);
            $max = trim((string)$rt['w_max']);
            if ($min === $max || $max === '') {
                $slot_ranges[$ts] = $min;
            } elseif (strlen($min) >= 19 && strlen($max) >= 19 && substr($min, 0, 10) === substr($max, 0, 10)) {
                $slot_ranges[$ts] = $min . ' – ' . substr($max, 11);
            } else {
                $slot_ranges[$ts] = $min . ' – ' . $max;
            }
        }
    }

    $df_per_slot = [];
    $q_df        = mysqli_query($koneksi, "SELECT time_slot, bigram, COUNT(DISTINCT COALESCE(id_twit, id)) AS df_val FROM bigrams GROUP BY time_slot, bigram");
    if ($q_df) {
        while ($row = mysqli_fetch_assoc($q_df)) {
            $ts = (int)$row['time_slot'];
            $bg = strtolower(trim($row['bigram']));
            $df_per_slot[$ts][$bg] = (int)$row['df_val'];
        }
    }

    $doc_bigrams     = [];
    $ner_input_texts = [];
    $where_doc       = ($selected_slot > 0) ? "WHERE b.time_slot = $selected_slot" : "";
    $q_docs          = mysqli_query($koneksi, "
        SELECT CONCAT(b.time_slot, ':', COALESCE(b.id_twit, b.id)) AS doc_key,
               b.final_text,
               b.bigram,
               COALESCE(t.isi_twit, tp.isi_twit, b.final_text) AS raw_text
        FROM bigrams b
        LEFT JOIN twitter t ON b.id_twit = t.id AND b.time_slot = t.time_slot
        LEFT JOIN twitter_processing tp ON b.id_twit = tp.id AND b.time_slot = tp.time_slot
        $where_doc
        ORDER BY b.id ASC
    ");
    if ($q_docs) {
        while ($rd = mysqli_fetch_assoc($q_docs)) {
            $did                               = $rd['doc_key'];
            $bg                                = strtolower(trim($rd['bigram']));
            $doc_bigrams[$did]['text']         = $rd['final_text'];
            $doc_bigrams[$did]['bigrams'][$bg] = true;
            $ner_input_texts[$did]             = $rd['raw_text'];
        }
    }

    $ner_result     = run_ner_cahya_wirawan(array_values($ner_input_texts));
    $boost_entities = array_map('strtolower', $ner_result['boost_tokens'] ?? []);

    $score_map     = [];
    $slots_to_rank = ($selected_slot > 0) ? [$selected_slot] : $slots;
    $t_denom       = max(1, $total_slots);

    foreach ($slots_to_rank as $slot_i) {
        if (!isset($df_per_slot[$slot_i])) {
            continue;
        }
        foreach ($df_per_slot[$slot_i] as $bg => $df_i) {
            $df_prev = 0;
            foreach ($slots as $s_prev) {
                if ($s_prev < $slot_i && isset($df_per_slot[$s_prev][$bg])) {
                    $df_prev += $df_per_slot[$s_prev][$bg];
                }
            }

            $is_boosted = false;
            foreach (explode(' ', $bg) as $w) {
                if (in_array($w, $boost_entities, true)) {
                    $is_boosted = true;
                    break;
                }
            }
            $boost = $is_boosted ? 1.5 : 1.0;

            $penyebut    = round(log10(($df_prev / $t_denom) + 1) + 1, 2);
            $skor_dfidft = (($df_i + 1) / $penyebut) * $boost;

            $score_map[$bg] = max($score_map[$bg] ?? 0, $skor_dfidft);
            $ranking_list[] = [
                'slot'    => $slot_i,
                'waktu'   => $slot_ranges[$slot_i] ?? '-',
                'bigram'  => $bg,
                'df_i'    => $df_i,
                'df_prev' => $df_prev,
                't'       => $t_denom,
                'skor'    => $skor_dfidft,
            ];
        }
    }

    usort($ranking_list, function ($a, $b) use ($selected_slot) {
        if ($selected_slot === 0 && $a['slot'] !== $b['slot']) {
            return $a['slot'] <=> $b['slot'];
        }
        if (abs($b['skor'] - $a['skor']) < 0.00001) {
            if ($b['df_i'] !== $a['df_i']) {
                return $b['df_i'] - $a['df_i'];
            }
            return strcmp($a['bigram'], $b['bigram']);
        }
        return ($b['skor'] > $a['skor']) ? 1 : -1;
    });

    $total_bigram_rows = count($ranking_list);
    foreach ($ranking_list as $item) {
        if ($item['skor'] > $max_score_val) {
            $max_score_val  = $item['skor'];
            $max_score_term = $item['bigram'];
        }
    }

    $filtered_ranking = $ranking_list;
    if ($cari !== '') {
        $q_lower          = strtolower($cari);
        $filtered_ranking = array_values(array_filter($ranking_list, function ($item) use ($q_lower) {
            return strpos(strtolower($item['bigram']), $q_lower) !== false;
        }));
    }

    $total_rows  = count($filtered_ranking);
    $total_pages = max(1, (int)ceil($total_rows / $limit));
    if ($page > $total_pages) {
        $page = $total_pages;
    }
    $offset        = ($page - 1) * $limit;
    $paged_ranking = array_slice($filtered_ranking, $offset, $limit);

    // Klasterisasi topik (Subbab 5.3.3 & 5.3.4 PDF)
    $top_ngrams_pool = array_keys($score_map);
    usort($top_ngrams_pool, function ($a, $b) use ($score_map) {
        return ($score_map[$b] <=> $score_map[$a]);
    });
    $top_ngrams = array_slice($top_ngrams_pool, 0, 25);

    if (count($top_ngrams) > 0 && count($doc_bigrams) > 0) {
        $doc_sets = [];
        foreach ($top_ngrams as $ng) {
            $doc_sets[$ng] = [];
            foreach ($doc_bigrams as $did => $info) {
                if (isset($info['bigrams'][$ng])) {
                    $doc_sets[$ng][] = $did;
                }
            }
        }

        $clusters = [];
        foreach ($top_ngrams as $idx => $ng) {
            $clusters[$idx] = [$ng];
        }

        $dist = [];
        $m    = count($top_ngrams);
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $m; $j++) {
                if ($i === $j) {
                    $dist[$i][$j] = 0.0;
                } else {
                    $set_a        = $doc_sets[$top_ngrams[$i]];
                    $set_b        = $doc_sets[$top_ngrams[$j]];
                    $inter        = count(array_intersect($set_a, $set_b));
                    $min_bc       = min(count($set_a), count($set_b));
                    $dist[$i][$j] = ($min_bc > 0) ? (1.0 - ($inter / $min_bc)) : 1.0;
                }
            }
        }

        $threshold = 0.50;
        while (count($clusters) > 1) {
            $keys   = array_keys($clusters);
            $min_d  = 999.0;
            $pair_a = null;
            $pair_b = null;

            for ($x = 0; $x < count($keys); $x++) {
                for ($y = $x + 1; $y < count($keys); $y++) {
                    $ka = $keys[$x];
                    $kb = $keys[$y];
                    if ($dist[$ka][$kb] < $min_d) {
                        $min_d  = $dist[$ka][$kb];
                        $pair_a = $ka;
                        $pair_b = $kb;
                    }
                }
            }

            if ($pair_a === null || $min_d > $threshold) {
                break;
            }

            $size_a            = count($clusters[$pair_a]);
            $size_b            = count($clusters[$pair_b]);
            $clusters[$pair_a] = array_merge($clusters[$pair_a], $clusters[$pair_b]);

            foreach ($keys as $k_other) {
                if ($k_other === $pair_a || $k_other === $pair_b) {
                    continue;
                }
                $avg_d                   = (($dist[$pair_a][$k_other] * $size_a) + ($dist[$pair_b][$k_other] * $size_b)) / ($size_a + $size_b);
                $dist[$pair_a][$k_other] = $avg_d;
                $dist[$k_other][$pair_a] = $avg_d;
            }
            unset($clusters[$pair_b]);
        }

        foreach ($clusters as $members) {
            usort($members, function ($a, $b) use ($score_map) {
                return ($score_map[$b] <=> $score_map[$a]);
            });
            $max_score        = $score_map[$members[0]] ?? 0;
            $topic_clusters[] = [
                'members'   => $members,
                'top_term'  => $members[0],
                'max_score' => $max_score,
            ];
        }

        usort($topic_clusters, function ($a, $b) {
            return ($b['max_score'] <=> $a['max_score']);
        });
    }
}

$scope_label = ($selected_slot > 0) ? "Slot #$selected_slot" : "Semua Time Slot";

$page_title   = "Perangkingan";
$page_heading = "Perangkingan BN-Grams (DF-IDFt)";
$page_crumb   = "Analisis";
include __DIR__ . '/header.php';
?>

<div class="stats-grid">
  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Cakupan Data</span>
      <span class="stat-icon"><?php echo svg_icon('clock', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo ($total_slots > 0) ? (($selected_slot > 0) ? "Slot #$selected_slot" : "Semua Slot") : "Slot #0"; ?></div>
    <p class="stat-note tabular-nums">Total <?php echo $total_slots; ?> slot tersedia</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Total DF-IDF<sub>t</sub></span>
      <span class="stat-icon"><?php echo svg_icon('hash', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo $total_bigram_rows; ?><span class="stat-unit">baris</span></div>
    <p class="stat-note"><?php echo $sudah_hitung ? 'Baris hasil perangkingan DF-IDF<sub>t</sub>' : 'Klik Hitung Perangkingan'; ?></p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Klaster Topik</span>
      <span class="stat-icon"><?php echo svg_icon('layers', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo count($topic_clusters); ?><span class="stat-unit">klaster</span></div>
    <p class="stat-note">Pengelompokan topik terkait</p>
  </div>

  <div class="stat-box">
    <div class="stat-head">
      <span class="stat-label">Skor DF-IDF<sub>t</sub> Tertinggi</span>
      <span class="stat-icon"><?php echo svg_icon('trending', 15); ?></span>
    </div>
    <div class="stat-value tabular-nums"><?php echo ($total_bigram_rows > 0) ? format_skor_pdf($max_score_val) : '-'; ?></div>
    <p class="stat-note"><?php echo ($total_bigram_rows > 0) ? 'Topik: ' . htmlspecialchars($max_score_term, ENT_QUOTES, 'UTF-8') : ($sudah_hitung ? 'Belum ada data' : 'Menunggu perhitungan'); ?></p>
  </div>
</div>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('trending', 16); ?> Parameter Perangkingan</h2>
      <p class="card-subtitle">Pilih Time Slot tertentu atau keseluruhan data, lalu klik Hitung Perangkingan untuk melihat hasilnya.</p>
    </div>
  </div>

  <form method="GET">
    <input type="hidden" name="hitung" value="1">
    <div class="form-grid form-grid-2">
      <div class="form-field">
        <label class="field-label" for="slot">Pilih Time Slot</label>
        <select id="slot" name="slot">
          <?php if ($total_slots > 0): ?>
            <option value="0" <?php echo ($selected_slot === 0) ? 'selected' : ''; ?>>Semua Time Slot (Keseluruhan)</option>
            <?php foreach ($slots as $s): ?>
              <option value="<?php echo $s; ?>" <?php echo ($selected_slot === $s) ? 'selected' : ''; ?>>
                Slot #<?php echo $s; ?>
              </option>
            <?php endforeach; ?>
          <?php else: ?>
            <option value="0">Belum ada data di tabel bigrams</option>
          <?php endif; ?>
        </select>
      </div>
    </div>

    <div class="btn-group">
      <button type="submit" class="btn btn-primary">
        <?php echo svg_icon('play', 14); ?>
        <span>Hitung Perangkingan</span>
      </button>
    </div>
  </form>
</section>

<?php if ($sudah_hitung): ?>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('trending', 16); ?> 1. Perangkingan Skor DF-IDF<sub>t</sub> (<?php echo htmlspecialchars($scope_label, ENT_QUOTES, 'UTF-8'); ?>)</h2>
      <p class="card-subtitle">Urutan skor DF-IDF<sub>t</sub> setiap bigram beserta waktu slot, frekuensi dokumen (df<sub>i</sub>), dan slot sebelumnya.</p>
    </div>
  </div>

  <form method="GET" class="table-toolbar">
    <input type="hidden" name="hitung" value="1">
    <input type="hidden" name="slot" value="<?php echo $selected_slot; ?>">
    <div class="toolbar-inline">
      <label class="toolbar-label" for="limit_r">Tampilkan</label>
      <select id="limit_r" name="limit" onchange="this.form.submit()">
        <?php foreach ([10, 25, 50, 100] as $opt): ?>
          <option value="<?php echo $opt; ?>" <?php echo ($limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="toolbar-inline">
      <div class="search-input-wrap">
        <?php echo svg_icon('search', 14); ?>
        <input type="text" name="q" placeholder="Cari bigram..." value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">
        <?php echo svg_icon('search', 13); ?><span>Cari</span>
      </button>
      <?php if ($cari !== ''): ?>
        <a href="perangkingan.php?hitung=1&slot=<?php echo $selected_slot; ?>&limit=<?php echo $limit; ?>" class="btn btn-outline btn-sm">
          <?php echo svg_icon('reset', 13); ?><span>Reset</span>
        </a>
      <?php endif; ?>
    </div>
  </form>

  <div class="table-responsive">
    <table class="w3-table-clean data-table">
      <thead>
        <tr>
          <th class="col-no">Rank</th>
          <th class="col-slot">Time Slot</th>
          <th class="col-time">Waktu</th>
          <th>Bigrams</th>
          <th class="col-num text-right">df<sub>i</sub></th>
          <th class="col-num text-right">df<sub>sebelum</sub></th>
          <th class="col-num text-right">t</th>
          <th class="col-score text-right">Skor DF-IDFt</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($paged_ranking) > 0): ?>
          <?php $rank_no = $offset + 1; ?>
          <?php foreach ($paged_ranking as $item): ?>
            <tr>
              <td class="tabular-nums text-muted"><?php echo $rank_no++; ?></td>
              <td class="tabular-nums"><span class="badge">Slot #<?php echo (int)$item['slot']; ?></span></td>
              <td class="tabular-nums text-muted"><?php echo htmlspecialchars($item['waktu'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="fw-semibold"><?php echo htmlspecialchars($item['bigram'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="tabular-nums text-right"><?php echo $item['df_i']; ?></td>
              <td class="tabular-nums text-right"><?php echo $item['df_prev']; ?></td>
              <td class="tabular-nums text-right"><?php echo $item['t']; ?></td>
              <td class="tabular-nums fw-semibold text-right"><?php echo format_skor_pdf($item['skor']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <?php echo render_empty_row(8, 'Belum ada data bigram untuk dirangking', 'Jalankan Ekstraksi Bigram terlebih dahulu atau ubah kata kunci pencarian.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php echo render_pagination($page, $total_pages, $total_rows, $limit, $offset, "hitung=1&slot=$selected_slot&limit=$limit&q=" . urlencode($cari), 'bigram'); ?>
</section>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('layers', 16); ?> 2. Topic Ranking (Klasterisasi Topik)</h2>
      <p class="card-subtitle">Pengelompokan bigram yang sering muncul bersama pada dokumen yang sama untuk menentukan topik utama.</p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="w3-table-clean data-table">
      <thead>
        <tr>
          <th class="col-rank">Peringkat</th>
          <th class="col-num">Klaster</th>
          <th>Anggota Bigrams dalam Klaster</th>
          <th class="col-term">Topik Utama</th>
          <th class="col-score text-right">Skor DF-IDFt</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($topic_clusters) > 0): ?>
          <?php foreach ($topic_clusters as $idx => $tc): ?>
            <tr>
              <td class="tabular-nums">
                <?php if ($idx === 0): ?>
                  <span class="badge badge-solid"><?php echo svg_icon('trending', 12); ?> #1 Trending</span>
                <?php else: ?>
                  <span class="badge">#<?php echo $idx + 1; ?></span>
                <?php endif; ?>
              </td>
              <td class="tabular-nums fw-semibold">K<?php echo $idx + 1; ?></td>
              <td>{<?php echo htmlspecialchars(implode(', ', $tc['members']), ENT_QUOTES, 'UTF-8'); ?>}</td>
              <td class="fw-semibold"><?php echo htmlspecialchars($tc['top_term'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="tabular-nums fw-semibold text-right"><?php echo format_skor_pdf($tc['max_score']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <?php echo render_empty_row(5, 'Belum ada data klaster topik', 'Jalankan Ekstraksi Bigram terlebih dahulu.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
