<?php
session_start();
require '../configs/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

// Cek ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Pembayaran tidak terkirim'); window.history.back();</script>";
    exit;
}

$id_pembayaran = $_GET['id'];

// Cek data ada atau tidak
$cek = mysqli_query($conn, "SELECT * FROM pembayaran WHERE id = '$id_pembayaran'");

if (!$cek || mysqli_num_rows($cek) === 0) {
    echo "<script>alert('Data pembayaran tidak ditemukan'); window.history.back();</script>";
    exit;
}

// Hapus data
$delete = mysqli_query($conn, "DELETE FROM pembayaran WHERE id = '$id_pembayaran'");

if ($delete) {
    echo "<script>
            alert('Pembayaran berhasil dihapus');
            window.history.back();   // Balik ke halaman sebelumnya
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus pembayaran');
            window.history.back();
          </script>";
}
?>
