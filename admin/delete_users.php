<?php
session_start();
include '../configs/database.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='users.php';</script>";
    exit;
}

$id = $_GET['id'];

$delete = mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan = '$id'");

if ($delete) {
    echo "<script>alert('User berhasil dihapus'); window.location='users.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus user'); window.location='users.php';</script>";
}
?>
