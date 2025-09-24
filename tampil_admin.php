<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}

$baris_per_halaman = 5;
$query_jumlah = "SELECT COUNT(*) AS jumlah FROM kerja";
$hasil_jumlah = mysqli_query($koneksi, $query_jumlah);
$baris = mysqli_fetch_assoc($hasil_jumlah);
$jumlah_baris = $baris['jumlah'];
$jumlah_halaman = ceil($jumlah_baris / $baris_per_halaman);
$halaman_sekarang = isset($_GET['halaman']) ? $_GET['halaman'] : 1;
$batas_awal = ($halaman_sekarang - 1) * $baris_per_halaman;

$sql = "SELECT * FROM kerja ORDER BY nama ASC LIMIT $batas_awal, $baris_per_halaman";
$query = mysqli_query($koneksi, $sql);

if(!$query){
    die ("SQL Error");
}else {
    echo "";
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pekerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="./style/style_tampil_admin.css">
  </head>
  <body>
    <div class="background-blur"></div>
    <center>
      <!-- NAVBAR -->
      <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
          <a class="navbar-brand">Transfer Pekerja</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto">              
              <li class="nav-item">
              <a class="nav-link" aria-current="page" href="logout.php" onclick="konfirmasiLogout()">Logout</a>
             </li>
            </ul>
          </div>
        </div>
      </nav>
    <!-- AKHIR NAVBAR -->

    <h3> Data Pekerja </h3>
    <table class="table table-bordered">
        <tr class="table-warning">
            <th> Nama </th>
            <th> Ubah </th>
            <th> Hapus </th>
        <tr>
        <?php
        while ($baris=mysqli_fetch_array($query))
        {
            echo"
            <tr>
              <td>$baris[nama]</td>
              <td><a href='edit_admin.php?id={$baris['id_pekerja']}' class='btn btn-success'>Ubah</a></td>
              <td><a href='hapus_admin.php?id={$baris['id_pekerja']}' class='btn btn-danger' onclick='konfirmasi()'>Hapus</a></td>
            </tr>
            ";
        }
        ?>
      </table>
      <nav aria-label="Page navigation example">
      <ul class="pagination justify-content-end">
        <?php
          if ($halaman_sekarang > 1) {
            echo "<a href='?halaman=" . ($halaman_sekarang - 1) . "'>Previous</a> ";
          }

          for ($hal = 1; $hal <= $jumlah_halaman; $hal++) {
            echo "<a href='?halaman=$hal'>$hal</a> ";
          }

          if ($halaman_sekarang < $jumlah_halaman) {
            echo "<a href='?halaman=" . ($halaman_sekarang + 1) . "'>Next</a>";
          }
        ?>
      </ul>
    </nav>
    </center>
    <script src="./js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>

    