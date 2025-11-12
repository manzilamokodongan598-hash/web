<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM kebudayaan WHERE id='$id'");
header("Location: admin_dashboard.php");
?>
