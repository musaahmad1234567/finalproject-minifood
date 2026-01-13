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

$id_user = $_SESSION['user_id'];

// Summary Data
$total_pesanan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE id_pelanggan = '$id_user'")
)['total'];

$total_belanja = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM pesanan WHERE id_pelanggan = '$id_user'")
)['total'];

$pesanan_terakhir = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pelanggan='$id_user' ORDER BY id_pesanan DESC LIMIT 1")
);

$pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE id_pelanggan='$id_user' AND status_pesanan='dipesan'")
)['total'];

// Statistik 7 hari terakhir
$statistik = mysqli_query($conn, "
    SELECT DATE(tanggal) AS tgl, COUNT(*) AS jumlah
    FROM pesanan
    WHERE id_pelanggan='$id_user' AND tanggal >= CURDATE() - INTERVAL 7 DAY
    GROUP BY DATE(tanggal)
");

$data_tgl = [];
$data_jumlah = [];
while ($row = mysqli_fetch_assoc($statistik)) {
    $data_tgl[] = $row['tgl'];
    $data_jumlah[] = $row['jumlah'];
}

// MENU FAVORIT USER (FIX)
$fav = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT menu.nama_menu, COUNT(*) AS total
    FROM pesanan
    JOIN menu ON pesanan.id_menu = menu.id_menu
    WHERE pesanan.id_pelanggan = '$id_user'
    GROUP BY pesanan.id_menu
    ORDER BY total DESC
    LIMIT 1
"));
?>

<style>
.dashboard-card {
    border-radius: 20px;
    padding: 22px;
    background: #fff;
    box-shadow: 0px 6px 18px rgba(0,0,0,0.08);
    transition: 0.2s;
}
.dashboard-card:hover { transform: translateY(-4px); }
.dashboard-icon {
    font-size: 48px;
    opacity: .15;
    position: absolute;
    right: 20px;
    top: 18px;
}
.bg-gradient-blue    { background: linear-gradient(135deg, #4c6ef5, #228be6); color:#fff; }
.bg-gradient-green   { background: linear-gradient(135deg, #40c057, #2f9e44); color:#fff; }
.bg-gradient-orange  { background: linear-gradient(135deg, #f59f00, #f08c00); color:#fff; }
.bg-gradient-purple  { background: linear-gradient(135deg, #7950f2, #6741d9); color:#fff; }

.track-container {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 30px 0;
}
.track-line {
    position: absolute;
    top: 22px;
    left: 0;
    height: 4px;
    width: 100%;
    background: #ddd;
}
.track-step {
    z-index: 5;
    width: 44px;
    height: 44px;
    background: #eaeaea;
    border-radius: 50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
    transition:0.3s;
}
.track-step.active {
    background: #4c6ef5;
    color:#fff;
}
</style>

<main class="app-main">
<div class="container mt-4">

        
    <h2 class="fw-bold mb-1">Selamat datang, <?= $_SESSION['user_name']; ?>! 👋</h2>
    <p class="text-muted mb-4">Ringkasan aktivitas akun Anda.</p>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card bg-gradient-blue position-relative">
                <div class="dashboard-icon bi bi-person"></div>
                <h4 class="fw-bold mb-1"><?= $_SESSION['user_name']; ?></h4>
                <p class="mb-0">Akun Anda</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card bg-gradient-green position-relative">
                <div class="dashboard-icon bi bi-cart-check"></div>
                <h4 class="fw-bold mb-1"><?= $total_pesanan ?></h4>
                <p class="mb-0">Total Pesanan</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboard-card bg-gradient-orange position-relative">
                <div class="dashboard-icon bi bi-cash-coin"></div>
                <h4 class="fw-bold mb-1">Rp<?= number_format($total_belanja,0,',','.'); ?></h4>
                <p class="mb-0">Total Belanja</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <a href="riwayat.php" class="text-decoration-none text-white">
                <div class="dashboard-card bg-gradient-purple position-relative">
                    <div class="dashboard-icon bi bi-clock-history"></div>
                    <h4 class="fw-bold mb-1">Riwayat</h4>
                    <p class="mb-0">Lihat semua →</p>
                </div>
            </a>
        </div>

    </div>

    <div class="mt-5">
        <h4 class="fw-bold mb-3">📦 Pesanan Terakhir</h4>

        <?php if ($pesanan_terakhir) { ?>
        
        <div class="card shadow-sm p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h5 class="fw-bold">ID Pesanan: <?= $pesanan_terakhir['id_pesanan']; ?></h5>
                    <p class="text-muted"><?= $pesanan_terakhir['tanggal']; ?></p>
                    <p class="fw-semibold">Total: Rp<?= number_format($pesanan_terakhir['total_harga'],0,',','.'); ?></p>
                </div>

                <div class="text-end">
                    <span class="badge 
                        <?= $pesanan_terakhir['status_pesanan'] == 'dipesan' ? 'bg-warning' : '' ?>
                        <?= $pesanan_terakhir['status_pesanan'] == 'dikirim' ? 'bg-info' : '' ?>
                        <?= $pesanan_terakhir['status_pesanan'] == 'selesai' ? 'bg-success' : '' ?>">
                        <?= ucfirst($pesanan_terakhir['status_pesanan']); ?>
                    </span>

                    <br><br>

                    <a href="detail_riwayat.php?id=<?= $pesanan_terakhir['id_pesanan']; ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
                </div>
            </div>

            <div class="track-container">
                <div class="track-line"></div>

                <div class="track-step <?= ($pesanan_terakhir['status_pesanan']=='dipesan'||$pesanan_terakhir['status_pesanan']=='dikirim'||$pesanan_terakhir['status_pesanan']=='selesai')?'active':'' ?>">1</div>

                <div class="track-step <?= ($pesanan_terakhir['status_pesanan']=='dikirim'||$pesanan_terakhir['status_pesanan']=='selesai')?'active':'' ?>">2</div>

                <div class="track-step <?= ($pesanan_terakhir['status_pesanan']=='selesai')?'active':'' ?>">3</div>
            </div>

            <div class="d-flex justify-content-between">
                <span>Dipesan</span>
                <span>Dikirim</span>
                <span>Selesai</span>
            </div>
        </div>

        <?php } else { ?>
            <div class="alert alert-info">Anda belum memiliki pesanan.</div>
        <?php } ?>
    </div>

    <div class="mt-5">
        <h4 class="fw-bold mb-3">❤️ Menu Favorit Anda</h4>

        <?php if ($fav) { ?>
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold mb-1"><?= $fav['nama_menu']; ?></h5>
            <p class="text-muted mb-0">Paling sering Anda pesan (<?= $fav['total']; ?> kali)</p>
        </div>
        <?php } else { ?>
        <div class="alert alert-secondary">Belum ada menu favorit.</div>
        <?php } ?>
    </div>

    <div class="mt-5">
        <h4 class="fw-bold mb-3">📊 Aktivitas Pesanan 7 Hari Terakhir</h4>

        <div class="card shadow-sm p-3">
            <canvas id="chartPesanan"></canvas>
        </div>
    </div>

</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartPesanan'), {
    type: 'line',
    data: {
        labels: <?= json_encode($data_tgl); ?>,
        datasets: [{
            label: 'Jumlah Pesanan',
            data: <?= json_encode($data_jumlah); ?>,
            borderWidth: 3
        }]
    }
});
</script>

<?php include '../includes/footer-dashboard.php'; ?>
