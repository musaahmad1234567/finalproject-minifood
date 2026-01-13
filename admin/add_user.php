<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $insert = mysqli_query($conn, "INSERT INTO pelanggan (nama, email, password, no_hp, alamat, role)
                                   VALUES ('$nama','$email','$password','$no_hp','$alamat','$role')");

    if ($insert) {
        echo "<script>alert('User berhasil ditambahkan'); window.location='users.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan user');</script>";
    }
}
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Add User</h3>
  </div>
</div>

<div class="app-content">
<div class="container-fluid">

<div class="card">
  <div class="card-body">

    <form method="POST">

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required></textarea>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
          <option value="users">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <button type="submit" name="submit" class="btn btn-primary">Submit</button>

    </form>

  </div>
</div>

</div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
