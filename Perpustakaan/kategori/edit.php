<?php
include '../koneksi.php';

if(isset($_POST['update'])){

    $id = $_POST['id_kategori'];
    $nama = $_POST['nama_kategori'];
    $deskripsi = $_POST['deskripsi'];

    $koneksi->query("
        UPDATE kategori
        SET
            nama_kategori = '$nama',
            deskripsi = '$deskripsi'
        WHERE id_kategori = '$id'
    ");

    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$data = $koneksi->query("
    SELECT * FROM kategori
    WHERE id_kategori = '$id'
");

$row = $data->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/style.css?v=1">
</head>
<body>

<div class="container">

    <h1>Edit Kategori</h1>

    <form method="POST">

        <input type="hidden"
               name="id_kategori"
               value="<?= $row['id_kategori']; ?>">

        <label>Nama Kategori</label>
        <input type="text"
               name="nama_kategori"
               value="<?= $row['nama_kategori']; ?>"
               required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="5"><?= $row['deskripsi']; ?></textarea>

        <button type="submit"
                name="update"
                class="btn">
            Update
        </button>

        <a href="index.php" class="btn-hapus">
            Kembali
        </a>

    </form>

</div>

</body>
</html>