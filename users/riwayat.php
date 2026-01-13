<?php
session_start();
require '../configs/database.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

include '../includes/header-dashboard.php';
include '../includes/navbar.php';

$id_user = $_SESSION['user_id'];
$result = mysqli_query($conn, "
    SELECT pesanan.*, menu.nama_menu 
    FROM pesanan
    JOIN menu ON pesanan.id_menu = menu.id_menu
    WHERE id_pelanggan = '$id_user'
    ORDER BY id_pesanan DESC
");
?>

<main class="app-main">
<div class="container mt-4">

<a href="index.php" class="btn btn-primary mb-3">
    ⬅ Kembali ke dashboard
</a>

<h3 class="fw-bold mb-3">📜 Riwayat Pesanan Saya</h3>

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-striped table-bordered text-center">
<thead>
<tr>
    <th>#</th>
    <th>Tanggal</th>
    <th>Menu</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Status</th>
    <th>Detail</th>
</tr>
</thead>


<tbody>
<?php
$no = 1;
while ($row = mysqli_fetch_assoc($result)):
?>
<tr>
    <td><?= $no++; ?></td>

    <td><?= $row['tanggal']; ?></td>

    <td><?= $row['nama_menu']; ?></td>

    <td><?= $row['jumlah']; ?></td>

    <td>Rp<?= number_format($row['total_harga'],0,',','.'); ?></td>

    <td>
        <span class="badge 
            <?= $row['status_pesanan']=='dipesan'?'bg-warning':'' ?>
            <?= $row['status_pesanan']=='dikirim'?'bg-info':'' ?>
            <?= $row['status_pesanan']=='selesai'?'bg-success':'' ?>
        ">
        <?= ucfirst($row['status_pesanan']); ?>
        </span>
    </td>

    <td>
        <a href="detail_riwayat.php?id=<?= $row['id_pesanan']; ?>" 
           class="btn btn-primary btn-sm">Lihat</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>

</table>

</div>
</div>

</div>
</main>

<?php include '../includes/footer-dashboard.php'; ?>
