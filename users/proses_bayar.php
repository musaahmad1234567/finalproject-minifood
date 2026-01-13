<?php
session_start();
include '../configs/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

$id_pembayaran = isset($_POST['id_pembayaran']) ? (int)$_POST['id_pembayaran'] : 0;
$metode = $_POST['metode'] ?? '';

// Validasi sederhana
if ($id_pembayaran <= 0 || $metode == '') {
    echo "<script>
            alert('Data pembayaran tidak valid!');
            window.location='riwayat.php';
          </script>";
    exit;
}

// upload file bukti (kalau ada)
$bukti = "";

if (!empty($_FILES['bukti_qris']['name'])) {
    $bukti = time() . "_" . $_FILES['bukti_qris']['name'];
    move_uploaded_file($_FILES['bukti_qris']['tmp_name'], "../uploads/" . $bukti);
}

if (!empty($_FILES['bukti_transfer']['name'])) {
    $bukti = time() . "_" . $_FILES['bukti_transfer']['name'];
    move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], "../uploads/" . $bukti);
}

if ($metode === "cod") {
    $bukti = ""; // COD tidak pakai bukti
}

// UPDATE KE TABEL PEMBAYARAN
$update = mysqli_query($conn, "
    UPDATE pembayaran SET
        metode = '$metode',
        bukti = '$bukti',
        status = 'process'
    WHERE id = '$id_pembayaran'
");

if ($update) {
    echo "<script>
            alert('Pembayaran berhasil diproses!');
            window.location='success_payment.php?id=$id_pembayaran';
          </script>";
} else {
    echo "<script>
            alert('Terjadi kesalahan!');
            window.location='pembayaran.php?id=$id_pembayaran';
          </script>";
}
?>
