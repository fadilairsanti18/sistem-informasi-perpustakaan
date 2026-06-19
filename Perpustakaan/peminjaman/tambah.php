<?php
include '../koneksi.php';

$anggota = $koneksi->query("SELECT * FROM anggota");
$buku    = $koneksi->query("SELECT * FROM buku");
$petugas = $koneksi->query("SELECT * FROM petugas");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css?v=9">
</head>
<body>

<div class="container">

    <h1>Tambah Peminjaman</h1>

    <form method="POST" action="simpan.php">

        <label>Anggota</label>
        <select name="anggota_id" required>

            <option value="">
                -- Pilih Anggota --
            </option>

            <?php while($a = $anggota->fetch_assoc()) { ?>

                <option value="<?= $a['id_anggota']; ?>">
                    <?= $a['nama']; ?>
                </option>

            <?php } ?>

        </select>


        <label>Buku</label>
        <select name="buku_id" required>

            <option value="">
                -- Pilih Buku --
            </option>

            <?php while($b = $buku->fetch_assoc()) { ?>

                <option value="<?= $b['id_buku']; ?>">
                    <?= $b['judul']; ?>
                </option>

            <?php } ?>

        </select>


        <label>Petugas</label>
        <select name="petugas_id" required>

            <option value="">
                -- Pilih Petugas --
            </option>

            <?php while($p = $petugas->fetch_assoc()) { ?>

                <option value="<?= $p['id_petugas']; ?>">
                    <?= $p['nama']; ?>
                </option>

            <?php } ?>

        </select>


        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" required>

        <label>Tanggal Kembali Rencana</label>
        <input type="date" name="tgl_kembali_rencana" required>

        <label>Status</label>
        <select name="status">

            <option value="dipinjam">
                Dipinjam
            </option>

            <option value="dikembalikan">
                Dikembalikan
            </option>

            <option value="terlambat">
                Terlambat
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