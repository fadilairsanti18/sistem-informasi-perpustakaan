<?php
include '../koneksi.php';

$anggota_id = $_POST['anggota_id'];
$buku_id = $_POST['buku_id'];
$petugas_id = $_POST['petugas_id'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali_rencana = $_POST['tgl_kembali_rencana'];
$status = $_POST['status'];
$denda = 0;

$query = "
INSERT INTO peminjaman
(
    anggota_id,
    buku_id,
    petugas_id,
    tgl_pinjam,
    tgl_kembali_rencana,
    status,
    denda
)
VALUES
(
    '$anggota_id',
    '$buku_id',
    '$petugas_id',
    '$tgl_pinjam',
    '$tgl_kembali_rencana',
    '$status',
    '$denda'
)
";
$koneksi->query($query);

/* Kurangi stok buku */
$koneksi->query("
UPDATE buku
SET stok = stok - 1
WHERE id_buku='$buku_id'
");

header('Location: index.php');
exit;
?>