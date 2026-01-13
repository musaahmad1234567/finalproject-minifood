<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Sanitasi input
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$metode = isset($_GET['metode']) ? mysqli_real_escape_string($conn, $_GET['metode']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
$per_page = $per_page > 0 ? $per_page : 10;
$offset = ($page - 1) * $per_page;

// build WHERE clause
$where = "WHERE 1=1 ";
if ($status !== '') {
    $where .= " AND pembayaran.status = '{$status}' ";
}
if ($metode !== '') {
    $where .= " AND pembayaran.metode = '{$metode}' ";
}
if ($search !== '') {
    // cari di id_pesanan, atau kolom pelanggan jika join
    $s = $search;
    $where .= " AND (pembayaran.id_pesanan LIKE '%{$s}%' OR pelanggan.nama LIKE '%{$s}%' OR pelanggan.email LIKE '%{$s}%') ";
}

// hitung total
$totalQ = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM pembayaran
    LEFT JOIN pesanan ON pembayaran.id_pesanan = pesanan.id_pesanan
    LEFT JOIN pelanggan ON pesanan.id_pelanggan = pelanggan.id_pelanggan
    {$where}
");
$totalRow = mysqli_fetch_assoc($totalQ);
$total = (int)$totalRow['total'];
$total_pages = max(1, ceil($total / $per_page));

// ambil data sesuai page
$query = mysqli_query($conn, "
    SELECT pembayaran.*, pesanan.total_harga, pelanggan.nama, pelanggan.email
    FROM pembayaran
    LEFT JOIN pesanan ON pembayaran.id_pesanan = pesanan.id_pesanan
    LEFT JOIN pelanggan ON pesanan.id_pelanggan = pelanggan.id_pelanggan
    {$where}
    ORDER BY pembayaran.id DESC
    LIMIT {$offset}, {$per_page}
");

function badgeStatus($s) {
    if ($s == 'unpaid') return '<span class="badge bg-danger">Unpaid</span>';
    if ($s == 'process') return '<span class="badge bg-warning text-dark">Process</span>';
    return '<span class="badge bg-success">Paid</span>';
}
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Manajemen Pembayaran</h3>
  </div>
</div>

<div class="app-content">
<div class="container-fluid">

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Search</label>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="ID Pesanan / Nama / Email">
      </div>

      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="">All</option>
          <option value="unpaid" <?= $status=='unpaid' ? 'selected' : '' ?>>Unpaid</option>
          <option value="process" <?= $status=='process' ? 'selected' : '' ?>>Process</option>
          <option value="paid" <?= $status=='paid' ? 'selected' : '' ?>>Paid</option>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label">Metode</label>
        <select name="metode" class="form-control">
          <option value="">All</option>
          <option value="qris" <?= $metode=='qris' ? 'selected' : '' ?>>Qris</option>
          <option value="transfer" <?= $metode=='transfer' ? 'selected' : '' ?>>Transfer</option>
          <option value="cod" <?= $metode=='cod' ? 'selected' : '' ?>>COD</option>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label">Per page</label>
        <select name="per_page" class="form-control">
          <?php foreach ([5,10,20,50] as $n) { ?>
            <option value="<?= $n ?>" <?= $per_page==$n ? 'selected' : '' ?>><?= $n ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="col-md-3 text-end">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="payments.php" class="btn btn-outline-secondary">Reset</a>
        <!-- Export link carries current query params -->
        <a href="export_payments.php?<?= $_SERVER['QUERY_STRING'] ?>" class="btn btn-success">Export CSV</a>
        <div class="form-check form-switch d-inline-block ms-2">
          <input class="form-check-input" type="checkbox" id="autoRefreshToggle">
          <label class="form-check-label" for="autoRefreshToggle">Auto-refresh</label>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body" id="paymentsTableWrapper">

    <!-- TABLE (dibungkus agar bisa di-reload via AJAX) -->
    <table class="table table-bordered table-striped">
      <thead class="text-center">
        <tr>
          <th>#</th>
          <th>ID Pesanan</th>
          <th>Pelanggan</th>
          <th>Metode</th>
          <th>Status</th>
          <th>Total</th>
          <th>Bukti</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody id="paymentsTableBody">
        <?php $no = $offset + 1; while ($p = mysqli_fetch_assoc($query)) { ?>
        <tr class="text-center">
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($p['id_pesanan']); ?></td>
          <td><?= htmlspecialchars($p['nama'] . ' / ' . $p['email']); ?></td>
          <td><?= htmlspecialchars(ucfirst($p['metode'])); ?></td>
          <td><?= badgeStatus($p['status']); ?></td>
          <td>Rp <?= number_format($p['total_harga'] ?? 0, 0, ',', '.'); ?></td>
          <td>
            <?php if (!empty($p['bukti'])) { ?>
              <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $p['id']; ?>">Lihat</button>
              <!-- Modal -->
              <div class="modal fade" id="modalBukti<?= $p['id']; ?>">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Bukti Pembayaran - #<?= $p['id_pesanan']; ?></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                      <img src="../uploads/<?= htmlspecialchars($p['bukti']) ?>" class="img-fluid rounded shadow">
                    </div>
                  </div>
                </div>
              </div>
            <?php } else { ?>
              <span class="text-muted">Belum upload</span>
            <?php } ?>
          </td>
          <td>
            <a href="delete_pembayaran.php?id=<?= $p['id']; ?>" 
              onclick="return confirm('Yakin ingin menghapus pembayaran ini?');"
              class="btn btn-danger btn-sm">
              Delete
            </a>

            <a href="detail_payment.php?id=<?= $p['id']; ?>" class="btn btn-secondary btn-sm">Detail</a>
            <a href="update_payment.php?id=<?= $p['id']; ?>" class="btn btn-primary btn-sm">Ubah Status</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

    <!-- Pagination -->
    <nav>
      <ul class="pagination">
        <?php
        // buat url dasar mempertahankan filter/search/per_page kecuali page
        $base_q = $_GET;
        unset($base_q['page']);
        $base_q = http_build_query($base_q);
        for ($i=1;$i<=$total_pages;$i++) {
          $active = $i==$page ? 'active' : '';
          $url = "payments.php?" . $base_q . "&page={$i}";
          echo "<li class='page-item {$active}'><a class='page-link' href='{$url}'>$i</a></li>";
        }
        ?>
      </ul>
    </nav>

  </div>
</div>

</div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>

<!-- JS: Auto-refresh (fetch payments_data.php every 10s if enabled) -->
<script>
const autoToggle = document.getElementById('autoRefreshToggle');
let autoInterval = null;

autoToggle.addEventListener('change', () => {
  if (autoToggle.checked) {
    fetchAndReplace(); // langsung fetch
    autoInterval = setInterval(fetchAndReplace, 10000);
  } else {
    clearInterval(autoInterval);
  }
});

function fetchAndReplace() {
  // ambil current query string
  const qs = window.location.search;
  fetch('payments_data.php' + qs)
    .then(r => r.text())
    .then(html => {
      document.getElementById('paymentsTableWrapper').innerHTML = html;
    })
    .catch(err => console.error(err));
}
</script>
