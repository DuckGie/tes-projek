<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_pekerja = $_GET['id'];

    // Ambil email pekerja yang akan dihapus
    $query_get_email = "SELECT email FROM kerja WHERE id_pekerja = $id_pekerja";
    $result_get_email = mysqli_query($koneksi, $query_get_email);
    $data_email = mysqli_fetch_assoc($result_get_email);
    $email_pekerja = $data_email['email'];

    // Query untuk menghapus data dari tabel login sesuai dengan email
    $hapus_login_data = "DELETE FROM login WHERE email = '$email_pekerja'";
    
    // Query untuk menghapus data dari tabel kerja sesuai dengan id_pekerja
    $hapus_kerja_data = "DELETE FROM kerja WHERE id_pekerja = $id_pekerja";
    
    // Eksekusi query penghapusan login
    if (mysqli_query($koneksi, $hapus_login_data) && mysqli_query($koneksi, $hapus_kerja_data)) {
        header("Location: tampil_admin.php");
        exit();
    } else {
        echo "Gagal menghapus data. Error: " . mysqli_error($koneksi);
    }
} else {
    echo "ID Pekerja tidak valid.";
}
?>
