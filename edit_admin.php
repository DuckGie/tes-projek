<?php
include "koneksi.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM kerja JOIN jurusan ON kerja.id_jurusan = jurusan.id_jurusan WHERE id_pekerja = $id";
    $query = mysqli_query($koneksi, $sql);
    $data_pekerja = mysqli_fetch_assoc($query);

    if ($data_pekerja) {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["proses"])) {
            $id_pekerja = $_POST['id_pekerja'];
            $nama = $_POST['nama'];
            $jenkel = $_POST['jenkel'];
            $tanggal_lahir = $_POST['tanggal_lahir'];
            $alamat = $_POST['alamat'];
            $no_hp = $_POST['no_hp'];
            $email = $_POST['email'];
            $id_jurusan = $_POST['id_jurusan'];

            $sql_update = "UPDATE kerja SET 
                                nama='$nama', 
                                jenkel='$jenkel', 
                                tanggal_lahir='$tanggal_lahir', 
                                alamat='$alamat', 
                                no_hp='$no_hp', 
                                email='$email', 
                                id_jurusan='$id_jurusan'  
                            WHERE id_pekerja='$id_pekerja'";

            if (mysqli_query($koneksi, $sql_update)) {
                header("Location: tampil_admin.php");
                exit();
            } else {
                echo "Update gagal: " . mysqli_error($koneksi);
            }
        }
    ?>
        <html>

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Edit Data ART</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        </head>

        <body style='background-color: GhostWhite;'>
            <center>
            <h3> Edit Data</h3>
            <div class="content container">  
                <div class="card" style="width: 100%;">
                    <form action="" method="post">
                        <div class="content container">  
                            <div class="card" style="width: 100%;">
                                <div class="card-body">
                                    <input type="hidden" name="id_pekerja" value="<?php echo $data_pekerja['id_pekerja']; ?>">
                                    <table class="table">
                                        <tr>
                                            <td> Nama </td>
                                            <td> : </td>
                                            <td> <input type="text" name="nama" value="<?php echo $data_pekerja['nama']; ?>"> </td>
                                        </tr>
                                        <tr>
                                            <td>Jenis kelamin</td>
                                            <td> :</td>
                                            <td>
                                                <select name="jenkel" id="jenkel">
                                                    <option value="Laki-laki" <?php echo ($data_pekerja['jenkel'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                                                    <option value="Perempuan" <?php echo ($data_pekerja['jenkel'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Tanggal Lahir </td>
                                            <td> : </td>
                                            <td> <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $data_pekerja['tanggal_lahir']; ?>" required> </td>
                                        </tr>
                                        <tr>
                                            <td> Alamat </td>
                                            <td> : </td>
                                            <td> <input type="text" name="alamat" value="<?php echo $data_pekerja['alamat']; ?>" required> </td>
                                        </tr>
                                        <tr>
                                            <td> No. Hp </td>
                                            <td> : </td>
                                            <td> <input type="text" name="no_hp" value="<?php echo $data_pekerja['no_hp']; ?>" required> </td>
                                        </tr>
                                        <tr>
                                            <td> Email </td>
                                            <td> : </td>
                                            <td> <input type="text" name="email" value="<?php echo $data_pekerja['email']; ?>" required> </td>
                                        </tr>
                                        <tr>
                                            <td> Jurusan </td>
                                            <td> : </td>
                                            <td>
                                                <select name="id_jurusan" required>
                                                    <?php
                                                    $query_jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan");
                                                    while ($data_jurusan = mysqli_fetch_array($query_jurusan)) {
                                                        $selected = ($data_jurusan['id_jurusan'] == $data_pekerja['id_jurusan']) ? 'selected' : '';
                                                        echo '<option value="' . $data_jurusan['id_jurusan'] . '" ' . $selected . '>' . $data_jurusan['nama_jurusan'] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Deskripsi </td>
                                            <td> : </td>
                                            <td> <input type="text" name="deskripsi" value="<?php echo $data_pekerja['deskripsi']; ?>" required> </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-center">
                                                <input type="submit" name="proses" value="Update" class="btn btn-success">
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
        </body>
        </html>
        <?php
    } else {
        echo "Error fetching data: " . mysqli_error($koneksi);
    }
} else {
    echo "ID Siswa tidak valid.";
}
?>