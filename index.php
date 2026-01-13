<?php 
include 'includes/header.php'; 
include 'includes/navbar-landing.php'; 
include 'configs/database.php'; // koneksi database
?>

<main class="app-main">
  <div class="app-content">
    <div class="container-fluid">

      <<!-- HERO SECTION -->
<section class="hero-section mt-4"
  style="
    background: url('assets/img/hero-bg.jpg') no-repeat center center/cover;
    border-radius: 20px;
    padding: 70px 20px;
    position: relative;
    overflow: hidden;
  "
>

  <!-- Dekorasi Makanan Kiri -->
  <img src="assets/img/food-left.png"
    style="
      position:absolute;
      left:0;
      bottom:0;
      width:260px;
      opacity:0.95;
    ">



  <div class="text-center position-relative">
    <h1 class="fw-bold display-5" style="color:#2d572c;">
      Hungry? Just <span style="color:#28a745;">MiniFood</span> it.
    </h1>

    <p class="mt-3 mx-auto" style="max-width:600px; color:#4a7c59; font-size:1.1rem;">
      Pesan makanan favoritmu dari tempat terbaik.  
      Pengiriman cepat, harga ramah, dan rasa istimewa setiap saat 🍗🥤🍜
    </p>

    <!-- Lokasi -->
<div class="position-relative mx-auto mt-4 p-4 shadow"
  style="background:white; width:75%; max-width:650px; border-radius:20px; border:1px solid #e0efd0;">

  <label class="fw-bold mb-2" style="color:#2d572c;">Your location</label>

  <!-- Input lokasi -->
  <div class="d-flex align-items-center gap-2">
    <div class="input-group" 
      onclick="toggleLocationDropdown()" 
      style="cursor:pointer; border-radius:15px;">

      <span class="input-group-text bg-white"
        style="border-radius:15px 0 0 15px; border:1px solid #a7c48c;">
        <i class="bi bi-geo-alt-fill" style="color:#e63946;"></i>
      </span>

      <input id="locationInput" type="text" 
        placeholder="Enter your location"
        readonly
        class="form-control"
        style="border:1px solid #a7c48c; border-left:0; cursor:pointer;">
      
      <span class="input-group-text bg-white" style="border:1px solid #a7c48c;">
        <i class="bi bi-chevron-down"></i>
      </span>
    </div>

    <button class="btn px-4" 
      style="background:#28a745; color:white; border-radius:15px; font-weight:600;">
      Explore
    </button>
  </div>

  <!-- Dropdown Lokasi -->
  <div id="locationDropdown" 
    class="shadow"
    style="
      display:none;
      margin-top:10px;
      background:white;
      border-radius:15px;
      border:1px solid #ddd;
      padding:15px;
    ">

    <div onclick="getCurrentLocation()" 
      style="cursor:pointer; display:flex; justify-content:space-between; align-items:center;">
      <span>Use your current location</span>
      <i class="bi bi-geo-fill" style="color:#28a745;"></i>
    </div>

  </div>

</div>


    </div>
  </div>
</section>


      <!-- Menu Section -->
<section id="menu" class="mt-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold" style="color:#28a745;">Menu Pilihan</h2>
    <p class="text-muted">Temukan berbagai menu spesial hanya di Mini Food.</p>
  </div>

  <div class="row">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM menu LIMIT 6");
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm h-100 border-0" style="border-radius: 15px;">
        
        <img src="uploads/<?= $row['gambar']; ?>" 
             class="card-img-top" 
             alt="<?= $row['nama_menu']; ?>" 
             style="border-top-left-radius:15px;border-top-right-radius:15px;">
        
        <div class="card-body text-center">
          <h5 class="card-title fw-bold text-dark"><?= $row['nama_menu']; ?></h5>
          <p class="text-muted mb-1"><?= ucfirst($row['kategori']); ?></p>
          <p class="fw-bold" style="color:#28a745;">
            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
          </p>
          <a href="users/pesan.php?id=<?= $row['id_menu']; ?>" 
             class="btn btn-sm" 
             style="background-color:#f4c430; color:#fff;">Pesan Sekarang</a>
        </div>

      </div>
    </div>
    <?php } ?>
  </div>

  <div class="text-center mt-4">
    <a href="menu.php" class="btn btn-outline-success" 
       style="border-color:#28a745; color:#28a745;">Lihat Semua Menu</a>
  </div>
</section>



      <!-- About Section -->
      <section class="mt-5 p-5 text-center text-white rounded" style="background: linear-gradient(135deg, #28a745, #99cc33);">
        <h2 class="fw-bold">Tentang Mini Food</h2>
        <p class="mt-3 mx-auto" style="max-width: 650px;">
          Mini Food adalah platform pemesanan makanan online yang memudahkan Anda memesan makanan favorit dari mana saja.
          Kami menyediakan berbagai pilihan hidangan lezat dengan harga terjangkau dan pengiriman cepat.  
          Rasakan kelezatan dan kesegaran dalam setiap gigitan!
        </p>
      </section>

      <!-- CITIES SECTION -->
<section class="mt-5 text-center">
  <h2 class="fw-bold mb-4" style="color:#2d572c;">Cities with MiniFood</h2>

  <div class="container">
    <div class="row justify-content-center">
      <!-- LIST KOTA -->
      <div class="col-lg-10">
        <div class="d-flex flex-wrap justify-content-center gap-3">

          <!-- Daftar kota (bisa ditambah bebas) -->
          <?php 
          $cities = [
            "Jakarta", "Bandung", "Surabaya", "Makassar", "Palembang",
            "Medan", "Balikpapan", "Semarang", "Manado", "Solo",
            "Samarinda", "Malang", "Padang", "Pontianak", "Banjarmasin",
            "Pekanbaru", "Jambi", "Mataram", "Sukabumi", "Pematangsiantar",
            "Tasikmalaya", "Serang", "Cirebon", "Magelang", "Purwokerto",
            "Kediri", "Madiun", "Karawang", "Jember", "Mojokerto"
          ];

          foreach ($cities as $city) {
            echo '
              <div 
                class="px-4 py-2"
                style="
                  background:white;
                  border:1px solid #d6e8c9;
                  border-radius:50px;
                  color:#1a7f37;
                  font-weight:500;
                ">
                '.$city.'
              </div>
            ';
          }
          ?>

        </div>

        <!-- Tombol Show All Cities -->
        <div class="mt-4">
          <button 
            class="btn px-4 py-2"
            style="
              background:#d6f8cc;
              border-radius:25px;
              color:#1a7f37;
              font-weight:600;
            ">
            Show all cities
          </button>
        </div>

      </div>
    </div>
  </div>

</section>


      <!-- Contact Section -->
      <section class="mt-5 mb-5 text-center">
        <h2 class="fw-bold mb-4" style="color:#28a745;">Hubungi Kami</h2>
        <p class="text-muted">Ada pertanyaan atau saran? Kami siap melayani Anda.</p>
        <div class="row justify-content-center mt-4">
          <div class="col-md-4 mb-3">
            <div class="card p-3 shadow-sm border-0" style="border-top: 4px solid #f4c430;">
              <h5><i class="bi bi-telephone-fill" style="color:#28a745;"></i> Telepon</h5>
              <p>+62 812-3456-7890</p>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card p-3 shadow-sm border-0" style="border-top: 4px solid #28a745;">
              <h5><i class="bi bi-envelope-fill" style="color:#f4c430;"></i> Email</h5>
              <p>info@minifood.com</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Footer -->
<footer class="mt-5 pt-5 pb-4" 
  style="background:#f7fbe9; color:#2d572c; border-radius:15px 15px 0 0; border-top:3px solid #d5e8b8;">
  <div class="container text-center">

    <!-- Logo -->
    <h2 class="fw-bold mb-3" style="color:#2d572c;">
      <i class="bi bi-egg-fried" style="color:#f4c430;"></i> MiniFood
    </h2>

    <!-- Tagline -->
    <p class="mb-4" style="font-size:1.2rem; color:#4a7c59;">
      Nikmati makanan favoritmu kapan saja 🍔🍕🥤
    </p>

    <!-- Download Buttons (optional) -->
    <div class="d-flex justify-content-center gap-3 mb-4">
      <img src="assets/img/googleplay.png" width="150" style="border-radius:10px;">
      <img src="assets/img/appstore.png" width="150" style="border-radius:10px;">
    </div>

    <!-- Language Selector -->
    <div class="d-flex justify-content-center mb-4">
      <select class="form-select w-auto text-center" 
        style="border-radius:20px; border:1px solid #a7c48c; background:white; color:#2d572c;">
        <option>Indonesia</option>
        <option>English</option>
      </select>
    </div>

    <!-- Links -->
    <div class="d-flex justify-content-center gap-4 mb-3">
      <a href="#" class="text-decoration-none" style="color:#4a7c59;">Privacy Policy</a>
      <a href="#" class="text-decoration-none" style="color:#4a7c59;">Terms of Service</a>
      <a href="#" class="text-decoration-none" style="color:#4a7c59;">Help</a>
    </div>

    <!-- Social Icons -->
    <div class="mb-4">
      <a href="#" class="fs-4 me-3" style="color:#4a7c59;"><i class="bi bi-instagram"></i></a>
      <a href="#" class="fs-4 me-3" style="color:#4a7c59;"><i class="bi bi-facebook"></i></a>
      <a href="#" class="fs-4" style="color:#4a7c59;"><i class="bi bi-twitter"></i></a>
    </div>

    <!-- Copyright -->
    <p class="mt-3 mb-0" style="font-size:0.9rem; color:#4a7c59;">
      © <?= date('Y'); ?> MiniFood — All rights reserved.  
      <br>Kesegaran dan kelezatan dalam setiap gigitan 🍜
    </p>

  </div>
</footer>


    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
