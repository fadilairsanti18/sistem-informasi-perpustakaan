<?php
include '../koneksi.php';

$data = $koneksi->query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <h1>Daftar Kategori</h1>

    <a href="tambah.php" class="btn">
        Tambah Kategori
    </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = $data->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id_kategori']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td><?= $row['deskripsi']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_kategori']; ?>" 
                class="btn-edit"> Edit </a>

                <a href="hapus.php?id=<?= $row['id_kategori']; ?>" 
                   class="btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>