<?php
include '../configs/database.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='payments.php';</script>";
    exit;
}
$id = (int)$_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pembayaran WHERE id='{$id}'");
$row = mysqli_fetch_assoc($data);
if (!$row) {
    echo "<script>alert('Data tidak ditemukan'); window.location='payments.php';</script>";
    exit;
}

$status = $row['status'];
if ($status == 'unpaid') $newStatus = 'process';
elseif ($status == 'process') $newStatus = 'paid';
else $newStatus = 'paid';

$update = mysqli_query($conn, "UPDATE pembayaran SET status='{$newStatus}' WHERE id='{$id}'");
if ($update) {
    echo "<script>alert('Status pembayaran berhasil diupdate'); window.location='payments.php';</script>";
} else {
    echo "<script>alert('Gagal update status'); window.location='payments.php';</script>";
}
?>        <td><?= htmlspecialchars($p['id_pesanan']) ?></td>
      <td><?= htmlspecialchars($p['nama']) ?><br><small><?= htmlspecialchars($p['email']) ?></small></td>
      <td><?= htmlspecialchars(ucfirst($p['metode'])) ?></td>