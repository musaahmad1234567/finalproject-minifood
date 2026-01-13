<?php
session_start();
require '../configs/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Query jumlah data
$total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan"))['total'];
$total_orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan"))['total'];
$active_menu    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE status_pesanan = 'dipesan'"))['total'];

?>

<style>
/* Card Premium */
.card-premium {
    border-radius: 20px;
    padding: 22px;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0px 8px 22px rgba(0,0,0,0.15);
    transition: 0.25s ease;
}
.card-premium:hover {
    transform: translateY(-6px);
    box-shadow: 0px 14px 30px rgba(0,0,0,0.20);
}

/* Gradient Variants */
.gradient-blue {
    background: linear-gradient(135deg, #4c6ef5, #228be6);
}
.gradient-green {
    background: linear-gradient(135deg, #40c057, #2f9e44);
}
.gradient-orange {
    background: linear-gradient(135deg, #f59f00, #f08c00);
}
.gradient-red {
    background: linear-gradient(135deg, #f03e3e, #c92a2a);
}

/* Icon */
.card-icon {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 60px;
    opacity: 0.15;
}

.card-premium h3 {
    font-size: 42px;
    margin: 0;
    font-weight: 700;
}

.card-premium p {
    font-size: 16px;
    margin: 0;
}

/* Footer small link */
.card-footer-small {
    margin-top: 15px;
    display: inline-block;
    font-weight: bold;
    color: #fff;
    text-decoration: underline;
}
.card-footer-small:hover {
    opacity: 0.7;
}
</style>

<main class="app-main">
<div class="container-fluid mt-4">

<h2 class="fw-bold mb-4">📊 Dashboard Admin</h2>

<div class="row g-4">

    <!-- Total Users -->
    <div class="col-lg-3 col-md-6">
        <div class="card-premium gradient-blue">
            <i class="bi bi-people card-icon"></i>
            <h3><?= $total_users ?></h3>
            <p>Total Users</p>
            <a href="users.php" class="card-footer-small">More info →</a>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="col-lg-3 col-md-6">
        <div class="card-premium gradient-green">
            <i class="bi bi-cart4 card-icon"></i>
            <h3><?= $total_orders ?></h3>
            <p>Total Orders</p>
            <a href="orders.php" class="card-footer-small">More info →</a>
        </div>
    </div>

    <!-- Total Menu -->
    <div class="col-lg-3 col-md-6">
        <div class="card-premium gradient-orange">
            <i class="bi bi-egg-fried card-icon"></i>
            <h3><?= $active_menu ?></h3>
            <p>Menu Tersedia</p>
            <a href="menu.php" class="card-footer-small">More info →</a>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="col-lg-3 col-md-6">
        <div class="card-premium gradient-red">
            <i class="bi bi-hourglass-split card-icon"></i>
            <h3><?= $pending_orders ?></h3>
            <p>Pending Orders</p>
            <a href="orders.php" class="card-footer-small">More info →</a>
        </div>
    </div>

</div>

</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
