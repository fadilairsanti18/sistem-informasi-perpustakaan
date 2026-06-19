<?php
include '../koneksi.php';

$data = $koneksi->query("SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Anggota</title>
    <link rel="stylesheet" href="../assets/style.css?v=5">
</head>
<body>

<div class="container">

    <h1>Daftar Anggota</h1>

    <a href="tambah.php" class="btn">
        Tambah Anggota
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Foto KTP</th>
            <th>Tanggal Daftar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = $data->fetch_assoc()) { ?>

        <tr>
            <td><?= $row['id_anggota']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['no_hp']; ?></td>
            <td>
            <img src="../upload/<?= $row['foto_ktp']; ?>"
             width="80">
            </td>
            <td><?= $row['tgl_daftar']; ?></td>
            <td><?= $row['status']; ?></td>

            <td>
                <div class="aksi">

                    <a href="edit.php?id=<?= $row['id_anggota']; ?>"
                       class="btn-edit">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $row['id_anggota']; ?>"
                       class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                        Hapus
                    </a>
                </div>
            </td>
        </tr>

        <?php } ?>

    </table>
</div>

</body>
</html>