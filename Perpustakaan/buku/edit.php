<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = $koneksi->query("
SELECT * FROM buku
WHERE id_buku='$id'
")->fetch_assoc();

$kategori = $koneksi->query("
SELECT * FROM kategori
");

if(isset($_POST['update'])){

    $kategori_id = $_POST['kategori_id'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    $koneksi->query("
    UPDATE buku SET
    kategori_id='$kategori_id',
    judul='$judul',
    pengarang='$pengarang',
    penerbit='$penerbit',
    tahun_terbit='$tahun_terbit',
    stok='$stok'
    WHERE id_buku='$id'
    ");

    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="../assets/style.css?v=4">
</head>
<body>

<div class="container">

<h1>Edit Buku</h1>

<form method="POST">

    <label>Judul Buku</label>
    <input type="text"
           name="judul"
           value="<?= $data['judul']; ?>"
           required>

    <label>Kategori</label>

    <select name="kategori_id" required>

        <?php while($k = $kategori->fetch_assoc()){ ?>

        <option value="<?= $k['id_kategori']; ?>"
        <?= ($k['id_kategori']==$data['kategori_id']) ? 'selected' : ''; ?>>

            <?= $k['nama_kategori']; ?>

        </option>

        <?php } ?>

    </select>

    <label>Pengarang</label>
    <input type="text"
           name="pengarang"
           value="<?= $data['pengarang']; ?>"
           required>

    <label>Penerbit</label>
    <input type="text"
           name="penerbit"
           value="<?= $data['penerbit']; ?>"
           required>

    <label>Tahun Terbit</label>
    <input type="number"
           name="tahun_terbit"
           value="<?= $data['tahun_terbit']; ?>"
           required>

    <label>Stok</label>
    <input type="number"
           name="stok"
           value="<?= $data['stok']; ?>"
           required>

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