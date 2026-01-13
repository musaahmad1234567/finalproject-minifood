<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

$id = $_GET['id'];
$id_user = $_SESSION['user_id'];

// Ambil data pesanan + menu
$q = mysqli_query($conn, "
    SELECT pesanan.*, menu.nama_menu, menu.harga, menu.gambar
    FROM pesanan
    JOIN menu ON pesanan.id_menu = menu.id_menu
    WHERE pesanan.id_pesanan = '$id' AND pesanan.id_pelanggan = '$id_user'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}
?>

<style>
.detail-card {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.10);
}
.detail-img {
    width: 100%;
    max-width: 250px;
    border-radius: 15px;
    object-fit: cover;
}
.info-title {
    font-weight: bold;
    color: #28a745;
}
.badge-status {
    padding: 6px 12px;
    border-radius: 20px;
}
</style>

<main class="app-main">
<div class="container py-5">

    <h3 class="fw-bold mb-3" style="color:#28a745;">Detail Pesanan</h3>

    <div class="detail-card">

        <div class="row">
            <div class="col-md-4 text-center">
                <img src="../uploads/<?= $data['gambar']; ?>" class="detail-img" alt="menu">
            </div>

            <div class="col-md-8">
                <h4 class="fw-bold"><?= $data['nama_menu']; ?></h4>

                <p><span class="info-title">Tanggal Pesan:</span><br>
                <?= date('d M Y', strtotime($data['tanggal'])); ?></p>

                <p><span class="info-title">Harga Satuan:</span><br>
                Rp <?= number_format($data['harga'], 0, ',', '.'); ?></p>

                <p><span class="info-title">Jumlah:</span><br>
                <?= $data['jumlah']; ?></p>

                <p><span class="info-title">Total Harga:</span><br>
                <span class="fw-bold text-success">Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></span></p>

                <p><span class="info-title">Status Pesanan:</span><br>
                <?php if ($data['status_pesanan'] == "dipesan"): ?>
                    <span class="badge-status bg-warning text-dark">Dipesan</span>
                <?php elseif ($data['status_pesanan'] == "dikirim"): ?>
                    <span class="badge-status bg-primary">Dikirim</span>
                <?php elseif ($data['status_pesanan'] == "selesai"): ?>
                    <span class="badge-status bg-success">Selesai</span>
                <?php else: ?>
                    <span class="badge-status bg-secondary">Tidak diketahui</span>
                <?php endif; ?>
                </p>

                <p><span class="info-title">Metode Pembayaran:</span><br>
                <?= $data['metode_pembayaran'] ? ucfirst($data['metode_pembayaran']) : '<span class="text-danger">Belum dipilih</span>' ?>
                </p>

                <hr>

                

                <a href="riwayat.php" class="btn btn-secondary px-4">Kembali</a>
            </div>
        </div>

    </div>

</div>
</main>

<?php include '../includes/footer.php'; ?>
