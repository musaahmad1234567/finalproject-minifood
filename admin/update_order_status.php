<?php
include '../configs/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orders.php'); exit;
}
$id_pesanan = mysqli_real_escape_string($conn, $_POST['id_pesanan']);
$status = mysqli_real_escape_string($conn, $_POST['status_pesanan']);

$u = mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '{$status}' WHERE id_pesanan = '{$id_pesanan}'");
if ($u) {
    echo "<script>alert('Status pesanan diupdate'); window.location='orders.php?id={$id_pesanan}';</script>";
} else {
    echo "<script>alert('Gagal update status pesanan'); window.location='orders.php';</script>";
}
