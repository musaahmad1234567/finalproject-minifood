<?php
session_start();
require 'configs/database.php';

// kalau sudah login
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// jika login ditekan
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi!";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM pelanggan WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {

                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['id_pelanggan'];
                $_SESSION['user_name'] = $row['nama'];
                $_SESSION['user_role'] = $row['role'];

                header("Location: index.php");
                exit;

            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Email tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

<style>

/* ============ BACKGROUND ANIMASI ============== */
body {
    height: 100vh;
    background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
    background-size: 300% 300%;
    animation: bgMove 12s infinite alternate;
    display: flex;
    justify-content: center;
    align-items: center;
}

@keyframes bgMove {
    0% { background-position: left top; }
    100% { background-position: right bottom; }
}

/* ============ LOGIN CARD ============== */
.login-container {
    width: 380px;
    background: rgba(255,255,255,0.08);
    padding: 35px 30px;
    border-radius: 18px;
    box-shadow: 0px 0px 20px rgba(0,255,255,.15);
    backdrop-filter: blur(12px);
    color: white;
    text-align: center;
}

h3.title {
    font-weight: 700;
    font-size: 28px;
    margin-bottom: 8px;
}

p.subtitle {
    color: #d1d1d1;
    margin-bottom: 25px;
}

/* ============ INPUT ============== */
.form-control {
    background: rgba(255,255,255,0.15);
    color: white;
    border: 1px solid rgba(255,255,255,0.2);
}
.form-control::placeholder {
    color: #e7e7e7;
}

.form-control:focus {
    background: rgba(255,255,255,0.25);
    color: white;
    box-shadow: none;
    border-color: cyan;
}

/* ============ BUTTON ============== */
.btn-cyan {
    background: linear-gradient(135deg, #00d4ff, #00a3cc);
    border: none;
    color: #fff;
    font-weight: 600;
}

.btn-cyan:hover {
    opacity: .85;
}

/* ============ SOCIAL LOGIN ============== */
.social-btn {
    border: 1px solid rgba(255,255,255,0.2);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    display: block;
    color: white;
    text-decoration: none;
}

.social-btn:hover {
    background: rgba(255,255,255,0.1);
    transition: .2s;
}

.google { border-left: 4px solid #db4437; }
.facebook { border-left: 4px solid #1877f2; }

/* ============ FOOTER LINK ============== */
.auth-link {
    color: cyan;
}
.auth-link:hover {
    opacity: .75;
}

</style>
</head>

<body>

<div class="login-container">

    <h3 class="title">Welcome Back</h3>
    <p class="subtitle">Silakan login untuk melanjutkan</p>

    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger py-1"><?= $error ?></div>
    <?php } ?>

    <form method="post">

        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button type="submit" name="login" class="btn btn-cyan btn-block w-100 mb-3">Login</button>

    </form>

    <!-- SOCIAL LOGIN -->
    <p class="text-light">Atau login menggunakan:</p>

    <a href="google-login.php" class="social-btn google">
        <i class="fab fa-google"></i> Login dengan Google
    </a>

    <a href="facebook-login.php" class="social-btn facebook">
        <i class="fab fa-facebook-f"></i> Login dengan Facebook
    </a>

    <p class="mt-3">
        Belum punya akun? <a href="register.php" class="auth-link">Register</a>
    </p>

</div>

</body>
</html>
