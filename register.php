<?php
session_start();
require 'configs/database.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

// Register logic
if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = "Semua kolom wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak cocok!";
    } else {
        $check = mysqli_prepare($conn, "SELECT email FROM pelanggan WHERE email=?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_prepare($conn, 
                "INSERT INTO pelanggan (nama, email, password) VALUES (?, ?, ?)"
            );
            mysqli_stmt_bind_param($insert, "sss", $name, $email, $hashed);

            if (mysqli_stmt_execute($insert)) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan saat mendaftar.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

<style>

/* BACKGROUND NEON */
body {
    height: 100vh;
    background: linear-gradient(135deg, #000428, #004e92, #3a0ca3);
    background-size: 300% 300%;
    animation: moveBg 10s infinite alternate;
    display: flex;
    justify-content: center;
    align-items: center;
}

@keyframes moveBg {
    0% { background-position: left top; }
    100% { background-position: right bottom; }
}

/* CONTAINER */
.register-container {
    width: 420px;
    background: rgba(255,255,255,0.1);
    border-radius: 18px;
    padding: 35px 30px;
    color: white;
    text-align: center;
    backdrop-filter: blur(12px);
    box-shadow: 0px 0px 30px rgba(0,255,255,.15);
}

/* TITLE */
h3.title {
    font-size: 28px;
    font-weight: 700;
}

p.subtitle {
    color: #dcdcdc;
    margin-bottom: 20px;
}

/* INPUT */
.form-control {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.25);
}
.form-control::placeholder { color: #efefef; }
.form-control:focus {
    border-color: cyan;
    background: rgba(255,255,255,0.3);
    box-shadow: none;
}

/* BUTTON */
.btn-cyan {
    background: linear-gradient(135deg, #00eaff, #0096c7);
    border: none;
    font-weight: 600;
    color: white;
}

.btn-cyan:hover { opacity: .8; }

/* LINK */
.auth-link {
    color: #00eaff;
    font-weight: 500;
}
.auth-link:hover { opacity: .75; }

/* SOCIAL LOGIN */
.social-btn {
    border: 1px solid rgba(255,255,255,0.2);
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 12px;
    display: block;
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.social-btn:hover {
    background: rgba(255,255,255,0.1);
}

.google { border-left: 4px solid #db4437; }
.facebook { border-left: 4px solid #1877f2; }

</style>

</head>
<body>

<div class="register-container">

    <h3 class="title">Create Account</h3>
    <p class="subtitle">Silakan isi data untuk mendaftar</p>

    <!-- ERROR / SUCCESS -->
    <?php if ($error != "") { ?>
        <div class="alert alert-danger py-1"><?= $error ?></div>
    <?php } ?>
    
    <?php if ($success != "") { ?>
        <div class="alert alert-success py-1"><?= $success ?></div>
    <?php } ?>

    <form method="post">

    <div class="form-group">
        <input type="text" name="name" class="form-control"
               placeholder="Nama lengkap" required>
    </div>

    <div class="form-group">
        <input type="email" name="email" class="form-control"
               placeholder="Email" required>
    </div>

    <div class="form-group">
        <input type="password" name="password" class="form-control"
               placeholder="Password" required>
    </div>

    <div class="form-group">
        <input type="password" name="confirm" class="form-control"
               placeholder="Konfirmasi Password" required>
    </div>

    <button type="submit" name="register" class="btn btn-cyan w-100 mb-3">
        Register
    </button>

</form>



    <p class="text-light">Atau daftar menggunakan:</p>

    <a href="google-login.php" class="social-btn google">
        <i class="fab fa-google"></i> Daftar dengan Google
    </a>

    <a href="facebook-login.php" class="social-btn facebook">
        <i class="fab fa-facebook-f"></i> Daftar dengan Facebook
    </a>

    <p class="mt-3">Sudah punya akun?
        <a href="login.php" class="auth-link">Login sekarang</a>
    </p>

</div>

</body>
</html>
