<?php
// partial renderer untuk table (dipanggil via AJAX)
session_start();
include '../configs/database.php';

// copy logika paginasi & filter dari payments.php
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$metode = isset($_GET['metode']) ? mysqli_real_escape_string($conn, $_GET['metode']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
$per_page = $per_page > 0 ? $per_page : 10;
$offset = ($page - 1) * $per_page;

$where = "WHERE 1=1 ";
if ($status !== '') $where .= " AND pembayaran.status = '{$status}' ";
if ($metode !== '') $where .= " AND pembayaran.metode = '{$metode}' ";
if ($search !== '') {
    $s = $search;
    $where .= " AND (pembayaran.id_pesanan LIKE '%{$s}%' OR pelanggan.nama LIKE '%{$s}%' OR pelanggan.email LIKE '%{$s}%') ";
}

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

// render partial: TABLE + PAGINATION (sama markup seperti di payments.php but only this card)
ob_start();
?>
<table class="table table-bordered table-striped">
  <thead class="text-center">
    <tr>
      <th>#</th><th>ID Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Status</th><th>Total</th><th>Bukti</th><th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = $offset + 1; while ($p = mysqli_fetch_assoc($query)) { ?>
    <tr class="text-center">
      <td><?= $no++; ?></td>
      <td><?= htmlspecialchars($p['id_pesanan']) ?></td>
      <td><?= htmlspecialchars($p['nama'] . ' / ' . $p['email']) ?></td>
      <td><?= htmlspecialchars(ucfirst($p['metode'])) ?></td>
      <td><?= badgeStatus($p['status']) ?></td>
      <td>Rp <?= number_format($p['total_harga'] ?? 0, 0, ',', '.') ?></td>
      <td>
        <?php if (!empty($p['bukti'])) { ?>
          <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $p['id']; ?>">Lihat</button>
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
        <a href="detail_payment.php?id=<?= $p['id']; ?>" class="btn btn-secondary btn-sm">Detail</a>
        <a href="update_payment.php?id=<?= $p['id']; ?>" class="btn btn-primary btn-sm">Ubah Status</a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<nav>
  <ul class="pagination">
    <?php
    $base_q = $_GET; unset($base_q['page']);
    $base_q = http_build_query($base_q);
    for ($i=1;$i<=$total_pages;$i++) {
      $active = $i==$page ? 'active' : '';
      $url = "payments.php?" . $base_q . "&page={$i}";
      echo "<li class='page-item {$active}'><a class='page-link' href='{$url}'>$i</a></li>";
    }
    ?>
  </ul>
</nav>

<?php
echo ob_get_clean();
