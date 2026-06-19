<?php
include '../koneksi.php';

$id = $_GET['id'];

if(isset($_POST['update'])){

    $nama       = $_POST['nama'];
    $email      = $_POST['email'];
    $no_hp      = $_POST['no_hp'];
    $foto_ktp   = $_POST['foto_ktp'];
    $tgl_daftar = $_POST['tgl_daftar'];
    $status     = $_POST['status'];

    $koneksi->query("
        UPDATE anggota
        SET
        nama='$nama',
        email='$email',
        no_hp='$no_hp',
        foto_ktp='$foto_ktp',
        tgl_daftar='$tgl_daftar',
        status='$status'
        WHERE id_anggota='$id'
    ");

    header("Location:index.php");
    exit;
}

$data = $koneksi->query("
    SELECT * FROM anggota
    WHERE id_anggota='$id'
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link rel="stylesheet" href="../assets/style.css?v=7">
</head>
<body>

<div class="container">

<h1>Edit Anggota</h1>

<form method="POST">

    <label>Nama</label>
    <input type="text"
           name="nama"
           value="<?= $data['nama']; ?>"
           required>

    <label>Email</label>
    <input type="email"
           name="email"
           value="<?= $data['email']; ?>">

    <label>No HP</label>
    <input type="text"
           name="no_hp"
           value="<?= $data['no_hp']; ?>">

    <label>Foto KTP</label>
    <input type="text"
           name="foto_ktp"
           value="<?= $data['foto_ktp']; ?>">

    <label>Tanggal Daftar</label>
    <input type="date"
           name="tgl_daftar"
           value="<?= $data['tgl_daftar']; ?>">

    <label>Status</label>

    <select name="status">

        <option value="aktif"
        <?= ($data['status']=='aktif') ? 'selected' : ''; ?>>
        Aktif
        </option>

        <option value="nonaktif"
        <?= ($data['status']=='nonaktif') ? 'selected' : ''; ?>>
        Nonaktif
        </option>

    </select>

    <button type="submit"
            name="update"
            class="btn">
        Update
    </button>

    <a href="index.php"
       class="btn-hapus">
        Kembali
    </a>

</form>

</div>

</body>
</html>