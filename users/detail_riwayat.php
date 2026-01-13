<?php
session_start();
require '../configs/database.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

include '../includes/header-dashboard.php';
include '../includes/navbar.php';

$id = $_GET['id'];
$id_user = $_SESSION['user_id'];

$q = mysqli_query($conn, "
    SELECT pesanan.*, menu.nama_menu, menu.gambar, pembayaran.bukti, pembayaran.metode
    FROM pesanan
    JOIN menu ON pesanan.id_menu = menu.id_menu
    LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan
    WHERE pesanan.id_pelanggan='$id_user' AND pesanan.id_pesanan='$id'
");


$data = mysqli_fetch_assoc($q);
?>

<main class="app-main">
<div class="container mt-4">

<a href="riwayat.php" class="btn btn-secondary btn-sm mb-3">← Kembali</a>

<div class="card shadow-sm">
<div class="card-body">

<h4 class="fw-bold mb-3">📦 Detail Pesanan</h4>

<div class="row">
    <div class="col-md-4">
        <img src="../uploads/<?= $data['gambar']; ?>" class="img-fluid rounded shadow" alt="">
    </div>

    <div class="col-md-8">

        <table class="table table-borderless">
            <tr>
                <th>Menu</th>
                <td><?= $data['nama_menu']; ?></td>
            </tr>

            <tr>
                <th>Tanggal</th>
                <td><?= $data['tanggal']; ?></td>
            </tr>

            <tr>
                <th>Jumlah</th>
                <td><?= $data['jumlah']; ?></td>
            </tr>

            <tr>
                <th>Total Harga</th>
                <td>Rp<?= number_format($data['total_harga'],0,',','.'); ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <span class="badge 
                        <?= $data['status_pesanan']=='dipesan'?'bg-warning':'' ?>
                        <?= $data['status_pesanan']=='dikirim'?'bg-info':'' ?>
                        <?= $data['status_pesanan']=='selesai'?'bg-success':'' ?>
                    ">
                        <?= ucfirst($data['status_pesanan']); ?>
                    </span>
                </td>
            </tr>

            <tr>
                <th>Metode Pembayaran</th>
                <td><?= ucfirst($data['metode']); ?></td>
            </tr>

            <tr>
                <th>Bukti Pembayaran</th>
                <td>
                    <?php if (!empty($data['bukti'])) { ?>
                        <img src="../uploads/<?= $data['bukti']; ?>" 
                             class="img-fluid rounded" 
                             style="max-width: 200px;">
                    <?php } else { ?>
                        <span class="text-danger">Belum ada bukti</span>
                    <?php } ?>
                </td>
            </tr>
        </table>

    </div>
</div>

</div>
</div>

</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
