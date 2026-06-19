<?php
include '../koneksi.php';

$id = $_GET['id'];

$koneksi->query("
DELETE FROM peminjaman
WHERE id_peminjaman='$id'
");

header("Location:index.php");
exit;
?>