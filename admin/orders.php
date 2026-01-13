<?php
// admin/pesanan.php
session_start();
require '../configs/database.php';

include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Ambil data pesanan
$result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Data Pesanan</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="card-title">Pesanan Masuk</h5>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr class="text-center">
              <th>#</th>
              <th>ID Pelanggan</th>
              <th>Tanggal</th>
              <th>Total Harga</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) :
          ?>
            <tr class="text-center">
              <td><?= $no++; ?></td>

              <td><?= $row['id_pelanggan']; ?></td>

              <td><?= $row['tanggal']; ?></td>

              <td>Rp<?= number_format($row['total_harga'], 0, ',', '.'); ?></td>

              <td>
                <form action="update_status_pesanan.php" method="POST">
                    <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan']; ?>">

                    <select name="status_pesanan" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="dipesan"  <?= $row['status_pesanan'] == 'dipesan' ? 'selected' : '' ?>>Dipesan</option>
                        <option value="dikirim" <?= $row['status_pesanan'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                        <option value="selesai" <?= $row['status_pesanan'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </form>
              </td>

              <td>
                <a href="delete_pesanan.php?id=<?= $row['id_pesanan']; ?>" 
                  class="btn btn-danger btn-sm"
                  onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                  Delete
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>

        </table>
      </div>
    </div>

  </div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
