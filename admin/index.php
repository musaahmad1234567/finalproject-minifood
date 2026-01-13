<?php
session_start();
require '../configs/database.php';

// Cek login
if (!isset($_SESSION['login']) || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil data dari database
$total_users   = $koneksi->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_menu    = $koneksi->query("SELECT COUNT(*) AS total FROM menu")->fetch_assoc()['total'];
$total_orders  = $koneksi->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$total_reviews = $koneksi->query("SELECT COUNT(*) AS total FROM reviews WHERE status='pending'")->fetch_assoc()['total'];

include '../includes/header-dashboard.php';
include '../includes/sidebar.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Header -->
  <section class="content-header">
    <div class="container-fluid">
      <h1 class="mb-1">Dashboard</h1>
      <small>Welcome back, <b><?= htmlspecialchars($_SESSION['user_name']); ?></b></small>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- Users -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?= $total_users ?></h3>
              <p>Total Users</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="users.php" class="small-box-footer">Lihat data <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Orders -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $total_orders ?></h3>
              <p>Total Orders</p>
            </div>
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <a href="orders.php" class="small-box-footer">Lihat data <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Menu -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $total_menu ?></h3>
              <p>Total Menu</p>
            </div>
            <div class="icon"><i class="fas fa-utensils"></i></div>
            <a href="menu.php" class="small-box-footer">Lihat data <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Reviews -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $total_reviews ?></h3>
              <p>Pending Reviews</p>
            </div>
            <div class="icon"><i class="fas fa-comments"></i></div>
            <a href="#" class="small-box-footer">Lihat data <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

      </div>

      <!-- Welcome Card -->
      <div class="card mt-3">
        <div class="card-body">
          <h4>👋 Selamat Datang, <b><?= htmlspecialchars($_SESSION['user_name']); ?></b></h4>
          <p>Gunakan panel admin ini untuk mengelola data pengguna, menu, dan pesanan.</p>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include '../includes/footer.php'; ?>
