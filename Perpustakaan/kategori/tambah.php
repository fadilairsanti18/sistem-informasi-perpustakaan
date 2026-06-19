<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../assets/style.css?v=1">
</head>
<body>

<div class="container">

    <h1>Tambah Kategori</h1>

    <form method="POST" action="simpan.php">

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="5"></textarea>

        <button type="submit" class="btn">Simpan</button>

        <a href="index.php" class="btn-hapus">
            Kembali
        </a>

    </form>

</div>

</body>
</html>