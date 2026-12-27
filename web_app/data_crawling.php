<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/ui_helpers.php';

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
    $where[]  = "isi_twit LIKE '%$cari_esc%'";
}
$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$total_rows  = (int)mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM twitter $where_sql"))['total'];
$total_pages = max(1, (int)ceil($total_rows / $limit));
if ($page > $total_pages) {
    $page   = $total_pages;
    $offset = ($page - 1) * $limit;
}

$data_q  = mysqli_query($koneksi, "SELECT * FROM twitter $where_sql ORDER BY id DESC LIMIT $limit OFFSET $offset");
$slots_q = mysqli_query($koneksi, "SELECT time_slot, COUNT(*) AS jml FROM twitter GROUP BY time_slot ORDER BY time_slot ASC");

$page_title   = "Data & Time Slot";
$page_heading = "Data & Time Slot";
$page_crumb   = "Akuisisi Data";
include __DIR__ . '/header.php';
?>

<section class="card">
  <div class="card-header">
    <div class="card-title-group">
      <h2 class="card-title"><?php echo svg_icon('database', 16); ?> Daftar Data Mentah</h2>
      <p class="card-subtitle">Saring data berdasarkan Time Slot atau kata kunci teks pada tabel <code>twitter</code>.</p>
    </div>
  </div>

  <form method="GET" class="table-toolbar">
    <div class="toolbar-inline">
      <label class="toolbar-label" for="slot">Time Slot</label>
      <select id="slot" name="slot" onchange="this.form.submit()">
        <option value="0">Semua Slot</option>
        <?php if ($slots_q): ?>
          <?php while ($sl = mysqli_fetch_assoc($slots_q)): ?>
            <?php $s_num = (int)$sl['time_slot']; ?>
            <option value="<?php echo $s_num; ?>" <?php echo ($slot_filter === $s_num) ? 'selected' : ''; ?>>
              Slot #<?php echo $s_num; ?> (<?php echo (int)$sl['jml']; ?> data)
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
        <input type="text" name="q" placeholder="Cari isi twit..." value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">
        <?php echo svg_icon('search', 13); ?><span>Cari</span>
      </button>
      <?php if ($slot_filter > 0 || $cari !== ''): ?>
        <a href="data_crawling.php" class="btn btn-outline btn-sm">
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
          <th class="col-id">ID</th>
          <th class="col-slot">Time Slot</th>
          <th class="col-time">Waktu</th>
          <th>Isi Twit</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($data_q && mysqli_num_rows($data_q) > 0): ?>
          <?php $no = $offset + 1; ?>
          <?php while ($row = mysqli_fetch_assoc($data_q)): ?>
            <tr>
              <td class="tabular-nums text-muted"><?php echo $no++; ?></td>
              <td class="tabular-nums text-muted"><?php echo (int)$row['id']; ?></td>
              <td class="tabular-nums"><span class="badge badge-solid">Slot #<?php echo (int)$row['time_slot']; ?></span></td>
              <td class="tabular-nums text-muted"><?php echo htmlspecialchars($row['waktu'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['isi_twit'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <?php echo render_empty_row(5, 'Data tidak ditemukan', 'Ubah filter Time Slot atau kata kunci pencarian.'); ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php echo render_pagination($page, $total_pages, $total_rows, $limit, $offset, "slot=$slot_filter&limit=$limit&q=" . urlencode($cari), 'data'); ?>
</section>

<?php include __DIR__ . '/footer.php'; ?>
