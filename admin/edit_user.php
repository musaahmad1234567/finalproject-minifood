<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='users.php';</script>";
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = '$id'");
$user = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $role = $_POST['role'];

    // Jika password diisi, update password
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE pelanggan 
                                       SET nama='$nama', email='$email', no_hp='$no_hp', alamat='$alamat', role='$role', password='$password'
                                       WHERE id_pelanggan='$id'");
    } else {
        $update = mysqli_query($conn, "UPDATE pelanggan 
                                       SET nama='$nama', email='$email', no_hp='$no_hp', alamat='$alamat', role='$role'
                                       WHERE id_pelanggan='$id'");
    }

    if ($update) {
        echo "<script>alert('User berhasil diupdate'); window.location='users.php';</script>";
    } else {
        echo "<script>alert('Gagal update user');</script>";
    }
}
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Edit User</h3>
  </div>
</div>

<div class="app-content">
<div class="container-fluid">

<div class="card">
  <div class="card-body">

    <form method="POST">

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $user['nama']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="<?= $user['email']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" value="<?= $user['no_hp']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required><?= $user['alamat']; ?></textarea>
      </div>

      <div class="mb-3">
        <label>Password (isi jika mau ganti)</label>
        <input type="password" name="password" class="form-control">
      </div>

      <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
          <option value="users" <?= $user['role']=='users' ? 'selected' : '' ?>>User</option>
          <option value="admin" <?= $user['role']=='admin' ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>

      <button type="submit" name="submit" class="btn btn-success">Update</button>

    </form>

  </div>
</div>

</div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
