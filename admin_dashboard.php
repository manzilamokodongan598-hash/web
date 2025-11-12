<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <div class="logo">Admin Panel </div>
    <ul>
      <li><a href="tambah_data.php">Tambah Data</a></li>
      <li><a href="index.php">Lihat Website</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <header>
    <h1>Selamat Datang, <?= $_SESSION['username']; ?>!</h1>
    <p>Kelola data kebudayaan di bawah ini.</p>
  </header>

  <section class="konten">
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM kebudayaan");
    while ($data = mysqli_fetch_array($result)) {
        echo "
        <div class='card'>
          <img src='img/$data[gambar]' alt='$data[nama_id]'>
          <h2>$data[nama_id]</h2>
          <p>$data[kategori_id]</p>
          <a href='hapus_data.php?id=$data[id]' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
        </div>
        ";
    }
    ?>
  </section>
</body>
</html>
