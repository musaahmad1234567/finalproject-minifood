<?php
session_start();

// Hapus semua variabel session
$_SESSION = [];
session_unset();


// Hancurkan session
session_destroy();

// Arahkan ke halaman login
header("Location: index.php");
exit;
?>
