<?php 
include 'includes/header.php'; 
include 'includes/navbar-landing.php'; 
include 'configs/database.php';
?>

<main class="app-main pt-4 mt-5">
  <div class="app-content">
    <div class="container-fluid py-4">

      <div class="text-center mb-4 mt-3">
        <h2 class="fw-bold" style="color:#28a745;">Semua Menu Mini Food</h2>
        <p class="text-muted">Temukan berbagai hidangan lezat pilihan kami 🍽️</p>
      </div>

      <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM menu ORDER BY id_menu DESC");
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
        ?>
          <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
              <img src="uploads/<?= $row['gambar']; ?>" class="card-img-top" alt="<?= $row['nama_menu']; ?>" style="border-top-left-radius:15px;border-top-right-radius:15px;">
              <div class="card-body text-center">
                <h5 class="fw-bold text-dark"><?= $row['nama_menu']; ?></h5>
                <p class="text-muted mb-1"><?= ucfirst($row['kategori']); ?></p>
                <p class="fw-bold" style="color:#28a745;">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                <a href="users/pesan.php?id=<?= $row['id_menu']; ?>" class="btn btn-sm" style="background-color:#f4c430; color:#fff;">Pesan Sekarang</a>
              </div>
            </div>
          </div>
        <?php 
          }
        } else {
          echo "<div class='col-12 text-center'><p class='text-muted'>Belum ada menu yang tersedia.</p></div>";
        }
        ?>
      </div>

    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
