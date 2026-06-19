<?php
include '../koneksi.php';

$id = $_GET['id'];

$koneksi->query("
    DELETE FROM kategori
    WHERE id_kategori = $id
");

header("Location: index.php");
exit;
?>