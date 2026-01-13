<?php
session_start();
include '../configs/database.php';

// same filter sanitization
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$metode = isset($_GET['metode']) ? mysqli_real_escape_string($conn, $_GET['metode']) : '';

$where = "WHERE 1=1 ";
if ($status !== '') $where .= " AND pembayaran.status = '{$status}' ";
if ($metode !== '') $where .= " AND pembayaran.metode = '{$metode}' ";
if ($search !== '') {
    $s = $search;
    $where .= " AND (pembayaran.id_pesanan LIKE '%{$s}%' OR pelanggan.nama LIKE '%{$s}%' OR pelanggan.email LIKE '%{$s}%') ";
}

$q = mysqli_query($conn, "
  SELECT pembayaran.*, pesanan.total_harga, pelanggan.nama, pelanggan.email
  FROM pembayaran
  LEFT JOIN pesanan ON pembayaran.id_pesanan = pesanan.id_pesanan
  LEFT JOIN pelanggan ON pesanan.id_pelanggan = pelanggan.id_pelanggan
  {$where}
  ORDER BY pembayaran.id DESC
");

$filename = "pembayaran_export_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename='.$filename);

$out = fopen('php://output', 'w');
fputs($out, "\xEF\xBB\xBF"); // BOM for Excel UTF-8

// header
fputcsv($out, ['ID Pembayaran','ID Pesanan','Nama','Email','Metode','Status','Total','Bukti','Tanggal']);

// rows
while ($r = mysqli_fetch_assoc($q)) {
    fputcsv($out, [
        $r['id'],
        $r['id_pesanan'],
        $r['nama'],
        $r['email'],
        $r['metode'],
        $r['status'],
        $r['total_harga'],
        $r['bukti'],
        $r['created_at'] ?? ''
    ]);
}

fclose($out);
exit;
