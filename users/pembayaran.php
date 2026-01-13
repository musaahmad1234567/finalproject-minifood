<?php
session_start();
include '../configs/database.php';
include '../includes/header-dashboard.php'; 
include '../includes/navbar.php';

// Pastikan sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='../login.php';</script>";
    exit;
}

// ambil id pembayaran dari URL
$id_pembayaran = $_GET['id'] ?? 0;

// ambil detail pembayaran + pesanan + menu
$q = mysqli_query($conn, "
    SELECT 
        pembayaran.id AS id_pembayaran,
        pembayaran.metode,
        pembayaran.status AS status_pembayaran,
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

// jika data ga ada
if (!$data) {
    echo "<script>alert('Data pembayaran tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}
?>

<main class="app-main">
<div class="container py-5">

    <div class="card shadow p-4">

        <h3 class="fw-bold mb-2">Pembayaran</h3>
        <small class="text-muted">ID Pesanan: <?= $data['id_pesanan'] ?></small><br>
        <small class="text-muted">ID Pembayaran: <?= $data['id_pembayaran'] ?></small>

        <hr>

        <p><b>Menu:</b> <?= $data['nama_menu'] ?></p>
        <p><b>Total Harga:</b> Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></p>
        <p><b>Tanggal:</b> <?= $data['tanggal'] ?></p>

        <hr>

        <form method="POST" action="proses_bayar.php" enctype="multipart/form-data">
            <!-- sekarang benar-benar kirim ID PEMBAYARAN -->
            <input type="hidden" name="id_pembayaran" value="<?= $data['id_pembayaran'] ?>">

            <label class="fw-bold">Metode Pembayaran</label>
            <select class="form-control mb-3" name="metode" id="metode_pembayaran" required>
                <option value="">-- Pilih --</option>
                <option value="qris">QRIS</option>
                <option value="transfer">Transfer Bank</option>
                <option value="cod">COD</option>
            </select>

            <!-- QRIS -->
            <div id="form_qris" class="p-3 border rounded mb-3" style="display:none;">
                <h5 class="fw-bold">Pembayaran QRIS</h5>
                <p>Scan QRIS berikut untuk melakukan pembayaran:</p>
                <img src="../assets/img/qris.jpg" width="200" class="mb-2"><br>
                <label>Upload bukti pembayaran:</label>
                <input type="file" name="bukti_qris" class="form-control">
            </div>

            <!-- TRANSFER -->
            <div id="form_transfer" class="p-3 border rounded mb-3" style="display:none;">
                <h5 class="fw-bold">Transfer Bank</h5>
                <p>Silakan transfer ke rekening berikut:</p>
                <b>BCA 123456789 a/n MiniFood</b>
                <br><br>
                <label>Upload bukti transfer:</label>
                <input type="file" name="bukti_transfer" class="form-control">
            </div>

            <!-- COD -->
            <div id="form_cod" class="p-3 border rounded mb-3" style="display:none;">
                <h5 class="fw-bold">Bayar di Tempat (COD)</h5>
                <p>Siapkan uang pas saat pesanan kamu sampai.</p>
            </div>

            <button class="btn btn-success w-100 fw-bold mt-3">Konfirmasi Pembayaran</button>
        </form>

    </div>

</div>

<script>
document.getElementById('metode_pembayaran').addEventListener('change', function() {
    let metode = this.value;

    document.getElementById('form_qris').style.display = 'none';
    document.getElementById('form_transfer').style.display = 'none';
    document.getElementById('form_cod').style.display = 'none';

    if (metode === "qris") {
        document.getElementById('form_qris').style.display = 'block';
    } 
    else if (metode === "transfer") {
        document.getElementById('form_transfer').style.display = 'block';
    } 
    else if (metode === "cod") {
        document.getElementById('form_cod').style.display = 'block';
    }
});
</script>

</main>
<?php include '../includes/footer.php'; ?>
