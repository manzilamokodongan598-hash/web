<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: admin_login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $nama_id = $_POST['nama_id'];
    $nama_en = $_POST['nama_en'];
    $kategori_id = $_POST['kategori_id'];
    $kategori_en = $_POST['kategori_en'];
    $deskripsi_id = $_POST['deskripsi_id'];
    $deskripsi_en = $_POST['deskripsi_en'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "img/" . $gambar;

    if (move_uploaded_file($tmp, $folder)) {
        $query = "INSERT INTO kebudayaan (nama_id, nama_en, kategori_id, kategori_en, gambar, deskripsi_id, deskripsi_en)
                  VALUES ('$nama_id', '$nama_en', '$kategori_id', '$kategori_en', '$gambar', '$deskripsi_id', '$deskripsi_en')";
        mysqli_query($koneksi, $query);
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Upload gambar gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Budaya</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-page">
  <div class="form-container">
    <h2>Tambah Data Budaya</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>Nama (Indonesia):</label>
      <input type="text" name="nama_id" required>
      <label>Nama (English):</label>
      <input type="text" name="nama_en" required>

      <label>Kategori (Indonesia):</label>
      <input type="text" name="kategori_id" required>
      <label>Kategori (English):</label>
      <input type="text" name="kategori_en" required>

      <label>Deskripsi (Indonesia):</label>
      <textarea name="deskripsi_id" required></textarea>
      <label>Deskripsi (English):</label>
      <textarea name="deskripsi_en" required></textarea>

      <label>Upload Gambar:</label>
      <input type="file" name="gambar" accept="image/*" required>

      <button type="submit" name="submit">Simpan</button>
    </form>
    <p><a href="admin_dashboard.php">← Kembali</a></p>
  </div>
</body>
</html>
