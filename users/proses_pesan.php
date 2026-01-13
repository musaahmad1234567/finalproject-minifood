<?php
session_start();
include '../configs/database.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login dulu'); window.location='../login.php';</script>";
    exit;
}

$id_user = $_SESSION['user_id'];
$id_menu = (int)$_POST['id_menu'];

$harga  = (int)$_POST['harga'];
$jumlah = (int)$_POST['jumlah'];

if ($jumlah < 1) $jumlah = 1;

$total_harga = $harga * $jumlah;
$tanggal = date("Y-m-d");

// INSERT KE TABEL PESANAN
mysqli_query($conn, "
    INSERT INTO pesanan (id_pelanggan, id_menu, jumlah, tanggal, total_harga, status_pesanan)
    VALUES ('$id_user', '$id_menu', '$jumlah', '$tanggal', '$total_harga', 'dipesan')
");

$id_pesanan = mysqli_insert_id($conn);

// INSERT KE PEMBAYARAN
mysqli_query($conn, "
    INSERT INTO pembayaran (id_pesanan, metode, status)
    VALUES ('$id_pesanan', '', 'unpaid')
");

$id_pembayaran = mysqli_insert_id($conn);

// redirect
echo "<script>
        window.location='pembayaran.php?id=$id_pembayaran';
      </script>";
?>
