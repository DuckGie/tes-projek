<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$login = mysqli_prepare($koneksi, "SELECT * FROM login WHERE email = ? AND password = ?");
mysqli_stmt_bind_param($login, "ss", $email, $password);
mysqli_stmt_execute($login);

$result = mysqli_stmt_get_result($login);

// Tambahkan pengecekan apakah data ditemukan
if ($data = mysqli_fetch_assoc($result)) {
    $_SESSION['email'] = $email;
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == "admin") {
        $_SESSION['email'] = $email;
        $_SESSION['level'] = "admin";
        header("Location: tampil_admin.php");
    } elseif ($data['level'] == "user") {
        $_SESSION['email'] = $email;
        $_SESSION['level'] = "user";
        header("Location: tampil_user_diri.php");
    } elseif ($data['level'] == "perusahaan") {
        $_SESSION['email'] = $email;
        $_SESSION['level'] = "perusahaan";
        header("Location: tampil.php");
    } else {
        echo '<script>window.location.href = "login.php?pesan=gagal";</script>';
    }
} else {
    echo '<script>window.location.href = "login.php?pesan=tidakAdaUser";</script>';
}

mysqli_stmt_close($login);
mysqli_close($koneksi);
?>
