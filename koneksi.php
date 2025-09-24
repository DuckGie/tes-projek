<?php 
$koneksi = mysqli_connect("localhost","root","","kerja");
if (!$koneksi) {
    die("<script>alert('Gagal tersambung dengan database.')</script>");
}else {
    echo " ";
}
?>