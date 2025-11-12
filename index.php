<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';

// Ambil bahasa yang dipilih (default: Indonesia)
$bahasa = isset($_GET['lang']) ? $_GET['lang'] : 'id';
?>
<!DOCTYPE html>
<html lang="<?= $bahasa ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $bahasa == 'id' ? 'Budaya Sulawesi Utara' : 'North Sulawesi Culture'; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- NAVBAR -->
  <nav>
    <div class="logo">Budaya Sulut</div>
    <ul>
      <li><a href="?lang=id">🇮🇩 Indonesia</a></li>
      <li><a href="?lang=en">🇬🇧 English</a></li>
    </ul>
  </nav>

  <!-- HEADER -->
  <header>
    <h1><?= $bahasa == 'id' ? 'Selamat Datang di Budaya Sulawesi Utara' : 'Welcome to North Sulawesi Culture'; ?></h1>
    <p><?= $bahasa == 'id' ? 'Mengenal lebih dekat kekayaan budaya Tanah Nyiur Melambai' : 'Discover the rich culture of the Land of the Waving Coconut Trees'; ?></p>
  </header>

  <!-- KONTEN -->
  <section class="konten">
    <?php
    $query = "SELECT * FROM kebudayaan";
    $result = mysqli_query($koneksi, $query);

    while ($data = mysqli_fetch_array($result)) {
        $nama = $bahasa == 'id' ? $data['nama_id'] : $data['nama_en'];
        $kategori = $bahasa == 'id' ? $data['kategori_id'] : $data['kategori_en'];
        $deskripsi = $bahasa == 'id' ? $data['deskripsi_id'] : $data['deskripsi_en'];
        $gambar = $data['gambar'];

        echo "
        <div class='card'>
          <img src='img/$gambar' alt='$nama'>
          <h2>$nama</h2>
          <p><b>$kategori</b></p>
          <p>$deskripsi</p>
        </div>
        ";
    }
    ?>
  </section>

  <footer>
    <p>© 2025 Budaya Sulut | <?= $bahasa == 'id' ? 'Dibuat oleh silsila' : 'Made by silsilaa'; ?></p>
  </footer>

</body>
</html>
