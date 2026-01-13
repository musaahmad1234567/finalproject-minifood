<?php
session_start();
require '../configs/database.php'; // koneksi

// Jika tombol submit ditekan
if (isset($_POST['submit'])) {

    $nama_menu = trim($_POST['nama_menu']);
    $kategori = trim($_POST['kategori']);
    $harga = trim($_POST['harga']);

    // Handle Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $folder = "../uploads/";

    // Validasi gambar
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        $error = "Format gambar tidak didukung. Gunakan JPG, JPEG, PNG, WebP.";
    } else {
        // Rename file agar tidak bentrok
        $newName = "menu_" . time() . "." . $ext;

        // Upload
        move_uploaded_file($tmp_name, $folder . $newName);

        // Insert ke database
        $query = "INSERT INTO menu (nama_menu, harga, kategori, gambar)
                  VALUES ('$nama_menu', '$harga', '$kategori', '$newName')";

        if (mysqli_query($conn, $query)) {
            header("Location: menu.php?success=1");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}

include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Add Menu</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card shadow-sm">
      <div class="card-header"><h5 class="card-title">Add New Menu</h5></div>
      <div class="card-body">

        <?php if (!empty($error)) : ?>
          <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">

          <div class="mb-3">
            <label>Food Name</label>
            <input type="text" name="nama_menu" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Category</label>
            <input type="text" name="kategori" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Price</label>
            <input type="number" name="harga" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Image</label>
            <input type="file" name="gambar" class="form-control" required>
          </div>

          <div class="text-end">
            <a href="menu.php" class="btn btn-secondary">Back</a>
            <button type="submit" name="submit" class="btn btn-primary">Save</button>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
