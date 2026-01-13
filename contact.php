<?php 
include 'includes/header.php'; 
include 'includes/navbar-landing.php'; 
?>

<link rel="stylesheet" href="contact.css">
<style>
    body {
    background: #f4f4f4;
    font-family: "Poppins", sans-serif;
}

/* HEADER */
.contact-header {
    text-align: center;
    margin-top: 70px;
    margin-bottom: 40px;
}
.contact-header h1 {
    font-size: 42px;
    font-weight: 700;
}
.contact-header h1 span {
    color: #ff6b3d;
}
.contact-header p {
    color: #666;
    font-size: 18px;
    margin-top: 8px;
}

/* WRAPPER */
.contact-wrapper {
    display: flex;
    gap: 35px;
    padding: 20px 60px;
}

/* LEFT INFO */
.contact-info {
    flex: 1;
    background: #fff;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,.1);
}
.contact-info h2 {
    font-size: 26px;
    margin-bottom: 25px;
}

.info-group {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 20px;
}
.info-group .icon {
    background: #ffe5d7;
    color: #ff6b3d;
    width: 55px;
    height: 55px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
    font-size: 26px;
}
.info-group h4 {
    margin-bottom: 2px;
    font-size: 18px;
}
.info-group p {
    color: #666;
}

/* FORM */
.contact-form {
    flex: 1;
    background: #ffffffdd;
    backdrop-filter: blur(5px);
    padding: 30px;
    border-radius: 18px;
    border: 1px solid #eee;
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
}
.contact-form h2 {
    font-size: 26px;
    margin-bottom: 20px;
}

.input-group {
    margin-bottom: 16px;
}
.input-group label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
}
.input-group input,
.input-group textarea {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #ccc;
}
textarea {
    height: 130px;
    resize: none;
}

/* BUTTON */
.send-btn {
    width: 100%;
    padding: 14px;
    background: #ff6b3d;
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 17px;
    cursor: pointer;
    transition: .2s;
}
.send-btn:hover {
    background: #ff5520;
}

/* ANIMATION */
.fade-in {
    opacity: 0;
    animation: fadeInUp .6s ease forwards;
}
@keyframes fadeInUp {
    from { opacity:0; transform:translateY(25px);}
    to { opacity:1; transform:translateY(0);}
}

/* RESPONSIVE */
@media(max-width: 860px) {
    .contact-wrapper {
        flex-direction: column;
        padding: 20px;
    }
}

</style>

<div class="contact-header">
    <h1>Hubungi <span>MiniFood</span></h1>
    <p>Kami siap membantu kamu kapan pun untuk pengalaman kuliner terbaik 🍔✨</p>
</div>

<div class="contact-wrapper">

    <!-- LEFT -->
    <div class="contact-info fade-in">
        <h2>Informasi Kontak</h2>

        <div class="info-group">
            <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
                <h4>Alamat</h4>
                <p>MiniFood HQ, Jakarta, Indonesia</p>
            </div>
        </div>

        <div class="info-group">
            <div class="icon"><i class="bi bi-telephone-fill"></i></div>
            <div>
                <h4>Telepon</h4>
                <p>+62 812 3456 7890</p>
            </div>
        </div>

        <div class="info-group">
            <div class="icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
                <h4>Email</h4>
                <p>support@minifood.com</p>
            </div>
        </div>

        <div class="info-group">
            <div class="icon"><i class="bi bi-clock-fill"></i></div>
            <div>
                <h4>Jam Operasional</h4>
                <p>Senin — Minggu • 08:00 – 23:00</p>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="contact-form fade-in" style="animation-delay:.25s;">
        <h2>Kirim Pesan</h2>

        <form action="#" method="POST">
            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="fullname" placeholder="Masukkan nama kamu..." required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email kamu..." required>
            </div>

            <div class="input-group">
                <label>Pesan</label>
                <textarea name="message" placeholder="Tulis pesanmu..." required></textarea>
            </div>

            <button class="send-btn">Kirim Pesan</button>
        </form>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
