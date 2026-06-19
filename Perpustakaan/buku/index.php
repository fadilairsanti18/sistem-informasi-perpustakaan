<?php
include '../koneksi.php';

$data = $koneksi->query("
    SELECT
        buku.*,
        kategori.nama_kategori
    FROM buku
    JOIN kategori
    ON buku.kategori_id = kategori.id_kategori
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="../assets/style.css?v=2">
</head>
<body>

<div class="container">

    <h1>Daftar Buku</h1>

    <a href="tambah.php" class="btn">
        Tambah Buku
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = $data->fetch_assoc()) { ?>

        <tr>

            <td><?= $row['id_buku']; ?></td>
            <td><?= $row['judul']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td><?= $row['pengarang']; ?></td>
            <td><?= $row['penerbit']; ?></td>
            <td><?= $row['tahun_terbit']; ?></td>
            <td><?= $row['stok']; ?></td>

            <td>
            <div class="aksi">
                <a href="edit.php?id=<?= $row['id_buku']; ?>" 
                class="btn-edit">
                Edit </a>

            <a href="hapus.php?id=<?= $row['id_buku']; ?>"
                class="btn-hapus"
                onclick="return confirm('Yakin ingin menghapus data?')">
                Hapus </a>
            </div>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>