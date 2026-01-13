<?php
include('../../configs/database.php');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tb_menu WHERE id_menu=$id");
header("Location: index.php");
?>
