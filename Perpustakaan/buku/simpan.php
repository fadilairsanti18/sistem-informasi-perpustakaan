<?php
include '../koneksi.php';

$kategori_id = $_POST['kategori_id'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'];
$stok = $_POST['stok'];

$query = "INSERT INTO buku
(kategori_id, judul, pengarang, penerbit, tahun_terbit, stok, foto_sampul)

VALUES

('$kategori_id',
 '$judul',
 '$pengarang',
 '$penerbit',
 '$tahun_terbit',
 '$stok')";

$koneksi->query($query);

header("Location:index.php");
exit;
?>