<?php
include '../koneksi.php';

$nama       = $_POST['nama'];
$email      = $_POST['email'];
$no_hp      = $_POST['no_hp'];
$tgl_daftar = $_POST['tgl_daftar'];
$status     = $_POST['status'];

/* Upload Foto */
$foto_ktp = "";

if(isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['name'] != ''){

    $foto_ktp = $_FILES['foto_ktp']['name'];

    move_uploaded_file(
        $_FILES['foto_ktp']['tmp_name'],
        "../upload/" . $foto_ktp
    );
}

$sql = "INSERT INTO anggota
(nama, email, no_hp, foto_ktp, tgl_daftar, status)

VALUES

('$nama',
 '$email',
 '$no_hp',
 '$foto_ktp',
 '$tgl_daftar',
 '$status')";

$koneksi->query($sql);

header('Location:index.php');
exit;
?>