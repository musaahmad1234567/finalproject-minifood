<?php
// admin/menu.php
session_start();
require '../configs/database.php';

include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Ambil data dari tabel menu
$result = mysqli_query($conn, "SELECT * FROM menu ORDER BY id_menu DESC");
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Menu</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card shadow-sm">
      <div class="card-header">
        <h5 class="card-title">Menu List</h5>
        <a href="add_menu.php" class="btn btn-primary btn-sm float-end">Add Menu</a>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr class="text-center">
              <th>#</th>
              <th>Food Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Image</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) :
          ?>
            <tr>
              <td class="text-center"><?= $no++; ?></td>
              <td><?= htmlspecialchars($row['nama_menu']); ?></td>
              <td><?= htmlspecialchars($row['kategori']); ?></td>
              <td><?= number_format($row['harga'], 0, ',', '.'); ?></td>

              <td class="text-center">
                <img src="../uploads/<?= $row['gambar']; ?>" width="60">
              </td>

              <td class="text-center">
                <a href="edit_menu.php?id=<?= $row['id_menu']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete_menu.php?id=<?= $row['id_menu']; ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Yakin mau hapus?')">Delete</a>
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
