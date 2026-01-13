<?php
session_start();
require '../configs/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

$id_pesanan     = $_POST['id_pesanan'];
$status_pesanan = $_POST['status_pesanan'];

// Update status
$query = mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status_pesanan' WHERE id_pesanan = '$id_pesanan'");

if ($query) {
    echo "<script>
            alert('Status pesanan berhasil diperbarui!');
            window.location.href = 'orders.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal memperbarui status!');
            window.location.href = 'orders.php';
          </script>";
}
?>
