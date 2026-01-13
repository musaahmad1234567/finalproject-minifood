<?php 
include 'includes/header.php'; 
include 'includes/navbar-landing.php'; 
include 'configs/database.php';
?>

<main class="app-main">
  <div class="app-content">
    <div class="container-fluid py-5">

      <div class="text-center mb-5 mt-4">
        <h2 class="fw-bold" style="color:#28a745;">Cara Memesan Menu di Mini Food</h2>
        <p class="text-muted">Ikuti langkah sederhana di bawah ini untuk menikmati makanan favoritmu 🍔</p>
      </div>

      <div class="row justify-content-center">
        <!-- Step 1 -->
        <div class="col-md-3 mb-4">
          <div class="card text-center shadow-sm border-0 h-100" style="border-top:4px solid #28a745;">
            <div class="card-body">
              <div class="mb-3">
                <i class="bi bi-search" style="font-size:40px; color:#f4c430;"></i>
              </div>
              <h5 class="fw-bold">1. Pilih Menu</h5>
              <p class="text-muted">Jelajahi menu makanan dan minuman yang tersedia sesuai selera Anda.</p>
            </div>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="col-md-3 mb-4">
          <div class="card text-center shadow-sm border-0 h-100" style="border-top:4px solid #f4c430;">
            <div class="card-body">
              <div class="mb-3">
                <i class="bi bi-cart-check" style="font-size:40px; color:#28a745;"></i>
              </div>
              <h5 class="fw-bold">2. Tambahkan ke Keranjang</h5>
              <p class="text-muted">Masukkan menu pilihan ke dalam keranjang belanja Anda.</p>
            </div>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="col-md-3 mb-4">
          <div class="card text-center shadow-sm border-0 h-100" style="border-top:4px solid #28a745;">
            <div class="card-body">
              <div class="mb-3">
                <i class="bi bi-credit-card" style="font-size:40px; color:#f4c430;"></i>
              </div>
              <h5 class="fw-bold">3. Lakukan Pembayaran</h5>
              <p class="text-muted">Lanjutkan ke halaman pembayaran dan selesaikan pesanan Anda dengan aman.</p>
            </div>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="col-md-3 mb-4">
          <div class="card text-center shadow-sm border-0 h-100" style="border-top:4px solid #f4c430;">
            <div class="card-body">
              <div class="mb-3">
                <i class="bi bi-bag-check-fill" style="font-size:40px; color:#28a745;"></i>
              </div>
              <h5 class="fw-bold">4. Pesanan Dikirim</h5>
              <p class="text-muted">Tunggu pesanan Anda diantar langsung ke tempat Anda oleh kurir kami.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- CTA -->
      <div class="text-center mt-5">
        <a href="menu.php" class="btn btn-lg" style="background-color:#28a745; color:#fff;">
          Mulai Pesan Sekarang
        </a>
      </div>

    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
