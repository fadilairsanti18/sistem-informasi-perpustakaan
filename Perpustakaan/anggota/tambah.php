<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="../assets/style.css?v=6">
</head>
<body>

<div class="container">

    <h1>Tambah Anggota</h1>

    <form method="POST"
      action="simpan.php"
      enctype="multipart/form-data">

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>No HP</label>
        <input type="text" name="no_hp">

        <label>Foto KTP</label>
        <input type="file" name="foto_ktp">

        <label>Tanggal Daftar</label>
        <input type="date" name="tgl_daftar">

        <label>Status</label>
        <select name="status">

            <option value="aktif">
                Aktif
            </option>

            <option value="nonaktif">
                Nonaktif
            </option>

        </select>

        <button type="submit" class="btn">
            Simpan
        </button>

        <a href="index.php" class="btn-hapus">
            Kembali
        </a>

    </form>

</div>

</body>
</html>