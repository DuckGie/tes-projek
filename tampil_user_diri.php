<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}

$email = $_SESSION['email'];

$query = "SELECT kerja.id_pekerja, kerja.gambar, kerja.nama, kerja.jenkel, kerja.tanggal_lahir, kerja.alamat, kerja.no_hp, kerja.deskripsi, jurusan.nama_jurusan FROM kerja LEFT JOIN jurusan ON kerja.id_jurusan = jurusan.id_jurusan WHERE kerja.email = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$baris = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Biodata </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="style/style_tampil_user.css">
  </head>
  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand">Biodata Singkat</a>
      </div>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto">              
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="logout.php" onclick="konfirmasiLogout()">Logout</a>
            </li>
          </ul>
        </div>
    </nav>
    <!-- AKHIR NAVBAR -->

    <div class="content container">  
      <div class="card" style="width: 100%;">
        <div class="card-body">
          <h5 class="card-title">Informasi Pribadi</h5>
          <h6 class="card-subtitle mb-2 text-body-secondary">Beberapa Informasi Pribadi Tidak Ditampilkan</h6>
          <table class="table">
              <tbody>
                  <?php if ($baris && isset($baris['nama'])) { ?>
                      <tr>
                          <td rowspan="9">
                            <div class="img"><img src="./foto_profil/<?php echo $baris['gambar']; ?>" width="300" height="400"></div>
                          </td>
                          <th scope="row"></th>
                          <td>Nama</td>
                          <td><input type="text" class="form-control" id="nama" value="<?php echo $baris['nama']; ?>" disabled></td>
                          <input type="hidden" id="id_pekerja" value="<?php echo $baris['id_pekerja']; ?>">
                      </tr>
                      <tr>
                          <th scope="row"></th>
                          <td>Jenis Kelamin</td>
                          <td><input type="text" class="form-control" id="nama" value="<?php echo $baris['jenkel']; ?>" disabled></td>
                      </tr>
                      <tr>
                          <th scope="row"></th>
                          <td>Tanggal Lahir</td>
                          <td><input type="text" class="form-control" id="tanggal_lahir" value="<?php echo $baris['tanggal_lahir']; ?>" disabled></td>
                      </tr>
                      <tr>
                          <th scope="row"></th>
                          <td>Alamat</td>
                          <td><textarea class="form-control" id="alamat" rows="4" disabled><?php echo $baris['alamat']; ?></textarea></td>
                      </tr>
                      <tr>
                          <th scope="row"></th>
                          <td>Nomor Hp</td>
                          <td><input type="text" class="form-control" id="no_hp" value="<?php echo $baris['no_hp']; ?>" disabled></td>
                      </tr>
                      <tr>
                          <th scope="row"></th>
                          <td>Jurusan</td>
                          <td><input type="text" class="form-control" id="jurusan" value="<?php echo $baris['nama_jurusan']; ?>" disabled></td>
                      </tr>
                      <tr>
                          <th scope="row"></th>
                          <td>Deskripsi</td>
                          <td><textarea class="form-control" id="deskripsi" rows="4" disabled><?php echo $baris['deskripsi']; ?></textarea></td>
                      </tr>
                      <tr>
                <td colspan="3" class="text-center">
                  <a href="edit_diri_user.php?id=<?php echo $baris['id_pekerja']; ?>" class="btn btn-success">Edit</a>
                </td>
              </tr>
              <tr>
                <td colspan="3" class="text-center">
                  <a href="hapus.php?id=<?php echo $baris['id_pekerja']; ?>" class="btn btn-danger" onclick="konfirmasi()">Hapus</a>
                </td>
              </tr>
                  <?php } else {
                      echo "<tr><td colspan='3'>Data tidak ditemukan</td></tr>";
                  } ?>
              </tbody>
          </table>
        </div>
      </div>
    </div>
    <script src="./js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>
