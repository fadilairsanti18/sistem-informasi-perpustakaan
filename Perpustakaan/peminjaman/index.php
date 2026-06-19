<?php
include '../koneksi.php';

$data = $koneksi->query("
SELECT
    p.*,
    a.nama AS nama_anggota,
    b.judul,
    pt.nama AS nama_petugas

FROM peminjaman p

JOIN anggota a
ON p.anggota_id = a.id_anggota

JOIN buku b
ON p.buku_id = b.id_buku

JOIN petugas pt
ON p.petugas_id = pt.id_petugas
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css?v=8">
</head>
<body>

<div class="container">

    <h1>Daftar Peminjaman</h1>

    <a href="tambah.php" class="btn">
        Tambah Peminjaman
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Petugas</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali Rencana</th>
            <th>Status</th>
            <th>Denda</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = $data->fetch_assoc()) { ?>

        <tr>

            <td><?= $row['id_peminjaman']; ?></td>

            <td><?= $row['nama_anggota']; ?></td>

            <td><?= $row['judul']; ?></td>

            <td><?= $row['nama_petugas']; ?></td>

            <td><?= $row['tgl_pinjam']; ?></td>

            <td><?= $row['tgl_kembali_rencana']; ?></td>

            <td><?= $row['status']; ?></td>

            <td>Rp <?= number_format($row['denda']); ?></td>

            <td>
                <div class="aksi">

                    <a href="edit.php?id=<?= $row['id_peminjaman']; ?>"
                       class="btn-edit">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $row['id_peminjaman']; ?>"
                       class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus data?')">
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