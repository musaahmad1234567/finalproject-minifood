<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Ambil data pelanggan
$query = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Users</h3>
  </div>
</div>

<div class="app-content">
<div class="container-fluid">

  <div class="card shadow-sm">
    <div class="card-header">
      <h5 class="card-title">Users List</h5>
      <a href="add_user.php" class="btn btn-primary btn-sm float-end">Add User</a>
    </div>

    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr class="text-center">
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Role</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          <?php 
          $no = 1;
          while ($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= $row['nama']; ?></td>
              <td><?= $row['email']; ?></td>
              <td><?= $row['no_hp']; ?></td>
              <td><?= $row['alamat']; ?></td>
              <td><?= ucfirst($row['role']); ?></td>

              <td class="text-center">
                <a href="edit_user.php?id=<?= $row['id_pelanggan']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_user.php?id=<?= $row['id_pelanggan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">Delete</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>

      </table>
    </div>
  </div>

</div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
