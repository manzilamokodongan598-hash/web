<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_budaya_sulut");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
