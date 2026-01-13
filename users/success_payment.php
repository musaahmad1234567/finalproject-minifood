<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php';
include '../includes/navbar.php';

// pastikan ID pembayaran ada
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='riwayat.php';</script>";
    exit;
}

$id_pembayaran = $_GET['id'];

// Ambil data lengkap dari pembayaran + pesanan + menu
$q = mysqli_query($conn, "
    SELECT 
        pembayaran.id AS id_pembayaran,
        pembayaran.metode,
        pembayaran.status AS status_pembayaran,
        pembayaran.bukti,
        pesanan.*,
        menu.nama_menu,
        menu.harga,
        menu.gambar
    FROM pembayaran
    JOIN pesanan ON pembayaran.id_pesanan = pesanan.id_pesanan
    JOIN menu ON pesanan.id_menu = menu.id_menu
    WHERE pembayaran.id = '$id_pembayaran'
");

$data = mysqli_fetch_assoc($q);

// Jika tidak ditemukan
if (!$data) {
    echo "<script>alert('Data pembayaran tidak ditemukan'); window.location='riwayat.php';</script>";
    exit;
}
?>

<main class="app-main">
    <div class="container py-5 text-center">

        <div class="card p-5 shadow" style="border-radius:20px;">
            <h2 class="text-success fw-bold">Pembayaran Berhasil! 🎉</h2>

            <p class="text-muted mt-2">Pesanan kamu sedang diproses.</p>

            <div class="text-start mx-auto mt-4" style="max-width:500px;">
                <p><strong>ID Pesanan:</strong> <?= $data['id_pesanan']; ?></p>
                <p><strong>ID Pembayaran:</strong> <?= $data['id_pembayaran']; ?></p>
                <p><strong>Metode Pembayaran:</strong> <?= ucfirst($data['metode']); ?></p>
                <p><strong>Total Harga:</strong> Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></p>
                <p><strong>Status Pesanan:</strong> <?= $data['status_pesanan']; ?></p>
                <p><strong>Status Pembayaran:</strong> <?= $data['status_pembayaran']; ?></p>
                <p><strong>Tanggal:</strong> <?= $data['tanggal']; ?></p>
            </div>

            <a href="riwayat.php" class="btn btn-success mt-4 px-4">Kembali ke Riwayat</a>
        </div>

    </div>
</main>

<?php include '../includes/footer.php'; ?>
