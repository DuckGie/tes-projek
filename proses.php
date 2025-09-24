<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $jenkel = $_POST['jenkel'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $deskripsi = $_POST['deskripsi'];
    $id_jurusan = $_POST['nama_jurusan'];
    $password = $_POST['password'];

    // Periksa apakah bidang file diatur sebelum mengaksesnya
    if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
        $namaFile = $_FILES["fileToUpload"]["name"];
        $gambar = basename($namaFile);
    
        $target_dir = "foto_profil/";
        $target_file = $target_dir . $gambar;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
        // Format yang diizinkan
        $allowedFormats = array("jpg", "jpeg");
    
        if (!in_array($imageFileType, $allowedFormats)) {
            echo "<script>alert('Hanya file JPG dan JPEG yang diizinkan'); history.go(-1);</script>";
            die();  // Memberhentikan eksekusi skrip
        }
    
        $uploadOk = 1;
    
        if (file_exists($target_file)) {
            echo "<script>alert('File sudah ada');</script>";
            $uploadOk = 0;
        }
    
        if ($uploadOk == 0) {
            echo "<script>alert('File tidak terupload');</script>";
        } else {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                $query = "INSERT INTO kerja  (`gambar`, `nama`, `jenkel`, `tanggal_lahir`, `alamat`, `no_hp`, `email`, `id_jurusan`, `deskripsi`) VALUES ('$gambar', '$nama','$jenkel','$tanggal_lahir','$alamat','$no_hp','$email','$id_jurusan', '$deskripsi')";
    
                if (mysqli_query($koneksi, $query)) {
                    $query2 = "INSERT INTO login (`email`, `password`, `level`) VALUES ('$email', '$password','user')";
    
                    if (mysqli_query($koneksi, $query2)) {
                        echo "<script>alert('Pendaftaran berhasil!'); window.location.href = 'login.php';</script>";
                    } else {
                        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
                    }
                } else {
                    echo "<script>alert('Tidak ada file yang diunggah');</script>";
                }
            } else {
                echo "<script>alert('Ada error saat upload');</script>";
            }
        }
    } else {
        echo "<script>alert('Tidak ada file yang diunggah');</script>";
    }
    
}
?>
