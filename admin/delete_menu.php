<?php
session_start();
require '../configs/database.php'; // koneksi

// pastikan ada ID
if (!isset($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = $_GET['id'];

// Ambil data untuk cek gambar
$query = mysqli_query($conn, "SELECT gambar FROM menu WHERE id_menu = '$id'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    header("Location: menu.php?error=notfound");
    exit;
}

// Hapus gambar dari folder
$gambar = $row['gambar'];
$path = "../uploads/" . $gambar;

if (file_exists($path)) {
    unlink($path); // hapus file gambar
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM menu WHERE id_menu = '$id'");

// Arahkan kembali ke menu
header("Location: menu.php?deleted=1");
exit;
