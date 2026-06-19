<?php
include '../koneksi.php';

$id = $_GET['id'];

$koneksi->query("
DELETE FROM anggota
WHERE id_anggota='$id'
");

header("Location:index.php");
exit;
?>