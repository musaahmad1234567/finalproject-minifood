<?php
include('../../configs/database.php');
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tb_menu WHERE id_menu=$id"));

if (isset($_POST['update'])) {
  $nama = $_POST['nama_menu'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];

  if ($_FILES['gambar']['name'] != '') {
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "../../uploads/$gambar");
    mysqli_query($conn, "UPDATE tb_menu SET nama_menu='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar' WHERE id_menu=$id");
  } else {
    mysqli_query($conn, "UPDATE tb_menu SET nama_menu='$nama', harga='$harga', deskripsi='$deskripsi' WHERE id_menu=$id");
  }

  header("Location: index.php");
}
?>

<?php include('../includes/header.php'); include('../includes/sidebar.php'); ?>

<div class="content-wrapper p-3">
  <h1>Edit Menu</h1>
  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label>Nama Menu</label>
      <input type="text" name="nama_menu" class="form-control" value="<?= $data['nama_menu'] ?>">
    </div>
    <div class="form-group">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>">
    </div>
    <div class="form-group">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control"><?= $data['deskripsi'] ?></textarea>
    </div>
    <div class="form-group">
      <label>Ganti Gambar</label>
      <input type="file" name="gambar" class="form-control">
      <img src="../../uploads/<?= $data['gambar'] ?>" width="80" class="mt-2">
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
  </form>
</div>

<?php include('../includes/footer.php'); ?>
