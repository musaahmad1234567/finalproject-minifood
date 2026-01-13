<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php'; 
include '../includes/navbar.php';

// Pastikan sudah login
if (!isset($_SESSION['user_id'])) {
  echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
  exit;
}

$id_menu = $_GET['id'] ?? 0;
$query = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id_menu'");
$menu = mysqli_fetch_assoc($query);

if (!$menu) {
  echo "<script>alert('Menu tidak ditemukan'); window.location='../menu.php';</script>";
  exit;
}
?>

<main class="app-main">
  <div class="container py-5">

    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card shadow" style="border-radius:15px;">
          <img src="../uploads/<?= $menu['gambar']; ?>" 
               class="card-img-top" 
               style="height:220px; object-fit:cover; border-radius:15px 15px 0 0;">

          <div class="card-body">

            <h3 class="fw-bold"><?= $menu['nama_menu']; ?></h3>
            <p class="text-muted"><?= ucfirst($menu['kategori']); ?></p>

            <p class="fw-bold" style="color:#28a745; font-size:1.2rem;">
              Harga: Rp <?= number_format($menu['harga'], 0, ',', '.'); ?>
            </p>

            <hr>

            <!-- Form Pesan -->
            <form action="proses_pesan.php" method="POST">
              <input type="hidden" name="id_menu" value="<?= $menu['id_menu']; ?>">
              <input type="hidden" name="harga" id="harga" value="<?= $menu['harga']; ?>">

              <label class="fw-bold">Jumlah</label>
              <input type="number" name="jumlah" id="jumlah" min="1" value="1"
                     class="form-control mb-3" required 
                     oninput="hitungTotal()">

              <label class="fw-bold">Total Harga</label>
              <input type="text" name="total_harga" id="total_harga" 
                     class="form-control mb-3" readonly>

              <button type="submit" 
                      class="btn w-100" 
                      style="background:#f4c430; color:white; font-weight:bold;">
                Pesan Sekarang
              </button>
            </form>

          </div>
        </div>

      </div>
    </div>

  </div>
</main>

<script>
function hitungTotal() {
  let harga = document.getElementById("harga").value;
  let jumlah = document.getElementById("jumlah").value;
  let total = harga * jumlah;

  document.getElementById("total_harga").value = total.toLocaleString("id-ID");
}

hitungTotal();
</script>

<?php include '../includes/footer.php'; ?>
