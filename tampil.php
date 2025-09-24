<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}

$query = "SELECT kerja.nama, kerja.gambar, jurusan.nama_jurusan FROM kerja LEFT JOIN jurusan ON kerja.id_jurusan = jurusan.id_jurusan";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pekerja</title>
  <link rel="stylesheet" href="./style/style_card.css">
</head>
<body>
      <!-- NAVBAR -->
      <ul>
        <li><a href="#home">Home</a></li>
        <li style="float:right"><a aria-current="page" href="logout.php" onclick="konfirmasiLogout()">Logout</a></li>
      </ul>
    <!-- AKHIR NAVBAR -->

    <h1>Pekerja yang Tersedia</h1>

    <div class="card-container">
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="card">';
        echo '<div class="card-border-top"></div>';
        echo '<div class="img"><img src="./foto_profil/' . $row['gambar'] . '" width="75" height="80"></div>';
        echo '<span>' . $row['nama'] . '</span>';
        echo '<p class="job">' . $row['nama_jurusan'] . '</p>';
        echo '<a href="deskripsi_diri.php?nama=' . urlencode($row['nama']) . '"><button>Detail</button></a>';
        echo '</div>';
    }
    ?>
    </div>

</body>
</html>