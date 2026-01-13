<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID pembayaran tidak ditemukan'); window.location='payments.php';</script>";
    exit;
}

$id = (int)$_GET['id'];

$q = mysqli_query($conn, "
    SELECT pembayaran.*, pesanan.total_harga, pesanan.id_pesanan,
           pelanggan.nama, pelanggan.email, pelanggan.no_hp, pelanggan.alamat
    FROM pembayaran
    LEFT JOIN pesanan ON pembayaran.id_pesanan = pesanan.id_pesanan
    LEFT JOIN pelanggan ON pesanan.id_pelanggan = pelanggan.id_pelanggan
    WHERE pembayaran.id = '$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='payments.php';</script>";
    exit;
}
?>

<main class="app-main">
<div class="app-content-header">
    <h3>Detail Pembayaran</h3>
</div>

<div class="app-content">
<div class="container-fluid">

<div class="row">

    <!-- DETAIL PEMBAYARAN -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <strong>Informasi Pembayaran</strong>
            </div>
            <div class="card-body">

                <p><strong>ID Pembayaran:</strong> <?= $data['id'] ?></p>
                <p><strong>ID Pesanan:</strong> <?= $data['id_pesanan'] ?></p>
                <p><strong>Metode:</strong> <?= ucfirst($data['metode']) ?></p>

                <p><strong>Status:</strong>
                    <?php if ($data['status']=='unpaid') echo '<span class="badge bg-danger">Unpaid</span>'; ?>
                    <?php if ($data['status']=='process') echo '<span class="badge bg-warning text-dark">Process</span>'; ?>
                    <?php if ($data['status']=='paid') echo '<span class="badge bg-success">Paid</span>'; ?>
                </p>

                <p><strong>Bukti Pembayaran:</strong></p>

                <?php if (!empty($data['bukti'])) { ?>
                    <img src="../uploads/<?= $data['bukti'] ?>" class="img-fluid rounded shadow mb-3">
                <?php } else { ?>
                    <div class="text-muted">Tidak ada bukti.</div>
                <?php } ?>

                <a href="update_payment.php?id=<?= $data['id'] ?>" class="btn btn-primary">Ubah Status Pembayaran</a>

            </div>
        </div>
    </div>

    <!-- DETAIL PESANAN -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <strong>Informasi Pesanan</strong>
            </div>
            <div class="card-body">
                <p><strong>Nama Pelanggan:</strong> <?= $data['nama'] ?></p>
                <p><strong>Email:</strong> <?= $data['email'] ?></p>
                <p><strong>No HP:</strong> <?= $data['no_hp'] ?></p>
                <p><strong>Alamat:</strong> <?= $data['alamat'] ?></p>
                <p><strong>Total Pembayaran:</strong> Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></p>

            </div>
        </div>
    </div>

</div>

</div>
</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
