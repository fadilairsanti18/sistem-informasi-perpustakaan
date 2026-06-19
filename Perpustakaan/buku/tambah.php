<?php
include '../koneksi.php';

$kategori = $koneksi->query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../assets/style.css?v=3">
</head>
<body>

<div class="container">

<h1>Tambah Buku</h1>

<form method="POST"
      action="simpan.php"
      enctype="multipart/form-data">

    <label>Judul Buku</label>
    <input type="text" name="judul" required>

    <label>Kategori</label>
    <select name="kategori_id" required>

        <option value="">-- Pilih Kategori --</option>

        <?php while($k = $kategori->fetch_assoc()) { ?>
            <option value="<?= $k['id_kategori']; ?>">
                <?= $k['nama_kategori']; ?>
            </option>
        <?php } ?>

    </select>

    <label>Pengarang</label>
    <input type="text" name="pengarang" required>

    <label>Penerbit</label>
    <input type="text" name="penerbit" required>

    <label>Tahun Terbit</label>
    <input type="number" name="tahun_terbit" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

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