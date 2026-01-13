<?php
session_start();
require '../configs/database.php'; // koneksi

// Ambil ID
if (!isset($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = $_GET['id'];

// Ambil data lama
$data = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu = '$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    echo "Data tidak ditemukan!";
    exit;
}

// Proses update
if (isset($_POST['submit'])) {

    $nama_menu = trim($_POST['nama_menu']);
    $kategori = trim($_POST['kategori']);
    $harga = trim($_POST['harga']);
    $gambar_lama = $row['gambar'];

    // Jika user upload gambar baru
    if ($_FILES['gambar']['name'] != "") {

        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $folder = "../uploads/";

        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $error = "Format gambar tidak valid!";
        } else {

            $newName = "menu_" . time() . "." . $ext;

            // Upload gambar baru
            move_uploaded_file($tmp_name, $folder . $newName);

            // Hapus gambar lama
            if (file_exists($folder . $gambar_lama)) {
                unlink($folder . $gambar_lama);
            }

            $gambar_final = $newName;
        }

    } else {
        // Tidak ganti gambar
        $gambar_final = $gambar_lama;
    }

    // Update database
    $query = "UPDATE menu SET 
                nama_menu='$nama_menu',
                kategori='$kategori',
                harga='$harga',
                gambar='$gambar_final'
              WHERE id_menu='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: menu.php?updated=1");
        exit;
    } else {
        $error = "Gagal update: " . mysqli_error($conn);
    }
}

include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<main class="app-main">
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-3">Edit Menu</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card shadow-sm">
      <div class="card-header"><h5 class="card-title">Edit Menu</h5></div>
      <div class="card-body">

        <?php if (!empty($error)) : ?>
          <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">

          <div class="mb-3">
            <label>Food Name</label>
            <input type="text" name="nama_menu" class="form-control" value="<?= $row['nama_menu']; ?>" required>
          </div>

          <div class="mb-3">
            <label>Category</label>
            <input type="text" name="kategori" class="form-control" value="<?= $row['kategori']; ?>" required>
          </div>

          <div class="mb-3">
            <label>Price</label>
            <input type="number" name="harga" class="form-control" value="<?= $row['harga']; ?>" required>
          </div>

          <div class="mb-3">
            <label>Current Image</label><br>
            <img src="../uploads/<?= $row['gambar']; ?>" width="100" class="mb-2"><br>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
          </div>

          <div class="text-end">
            <a href="menu.php" class="btn btn-secondary">Back</a>
            <button type="submit" name="submit" class="btn btn-primary">Update</button>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
