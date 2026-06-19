<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = $koneksi->query("
SELECT * FROM peminjaman
WHERE id_peminjaman='$id'
");

$row = $data->fetch_assoc();

if(isset($_POST['update'])){

    $anggota_id = $_POST['anggota_id'];
    $buku_id = $_POST['buku_id'];
    $petugas_id = $_POST['petugas_id'];

    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali_rencana = $_POST['tgl_kembali_rencana'];
    $tgl_kembali_aktual = $_POST['tgl_kembali_aktual'];

    $status = $_POST['status'];

    $denda = 0;

    // Hitung denda jika buku dikembalikan
    if($status == 'dikembalikan' && !empty($tgl_kembali_aktual)){

        $rencana = strtotime($tgl_kembali_rencana);
        $aktual = strtotime($tgl_kembali_aktual);

        $terlambat = ($aktual - $rencana) / (60 * 60 * 24);

        if($terlambat > 0){
            $denda = $terlambat * 5000;
        }

        /*
        Tambah stok hanya jika sebelumnya
        belum dikembalikan
        */
        if($row['status'] != 'dikembalikan'){

            $koneksi->query("
            UPDATE buku
            SET stok = stok + 1
            WHERE id_buku='$buku_id'
            ");

        }
    }

    $koneksi->query("
    UPDATE peminjaman SET

    anggota_id='$anggota_id',
    buku_id='$buku_id',
    petugas_id='$petugas_id',

    tgl_pinjam='$tgl_pinjam',
    tgl_kembali_rencana='$tgl_kembali_rencana',
    tgl_kembali_aktual='$tgl_kembali_aktual',

    status='$status',
    denda='$denda'

    WHERE id_peminjaman='$id'
    ");

    header('Location:index.php');
    exit;
}

$anggota = $koneksi->query("SELECT * FROM anggota");
$buku = $koneksi->query("SELECT * FROM buku");
$petugas = $koneksi->query("SELECT * FROM petugas");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css?v=10">
</head>
<body>

<div class="container">
<h1>Edit Peminjaman</h1>
<form method="POST">
    <label>Anggota</label>
    <select name="anggota_id">

        <?php while($a = $anggota->fetch_assoc()){ ?>

        <option
        value="<?= $a['id_anggota']; ?>"
        <?= ($a['id_anggota']==$row['anggota_id']) ? 'selected' : ''; ?>
        > <?= $a['nama']; ?>
        </option>

        <?php } ?>

    </select>
    <label>Buku</label>
    <select name="buku_id">

        <?php while($b = $buku->fetch_assoc()){ ?>

        <option
        value="<?= $b['id_buku']; ?>"
        <?= ($b['id_buku']==$row['buku_id']) ? 'selected' : ''; ?>
        > <?= $b['judul']; ?>
        </option>

        <?php } ?>

    </select>
    <label>Petugas</label>
    <select name="petugas_id">

        <?php while($p = $petugas->fetch_assoc()){ ?>

        <option
        value="<?= $p['id_petugas']; ?>"
        <?= ($p['id_petugas']==$row['petugas_id']) ? 'selected' : ''; ?>
        >
            <?= $p['nama']; ?>
        </option>

        <?php } ?>

    </select>
    <label>Tanggal Pinjam</label>
    <input
    type="date"
    name="tgl_pinjam"
    value="<?= $row['tgl_pinjam']; ?>"
    >
    <label>Tanggal Kembali Rencana</label>
    <input
    type="date"
    name="tgl_kembali_rencana"
    value="<?= $row['tgl_kembali_rencana']; ?>"
    >
    <label>Tanggal Kembali Aktual</label>
    <input
    type="date"
    name="tgl_kembali_aktual"
    value="<?= $row['tgl_kembali_aktual']; ?>"
>

    <label>Status</label>

    <select name="status">

        <option value="dipinjam"
        <?= ($row['status']=='dipinjam')?'selected':''; ?>>
        Dipinjam
        </option>

        <option value="dikembalikan"
        <?= ($row['status']=='dikembalikan')?'selected':''; ?>>
        Dikembalikan
        </option>

        <option value="terlambat"
        <?= ($row['status']=='terlambat')?'selected':''; ?>>
        Terlambat
        </option>

    </select>

    <button type="submit"
            name="update"
            class="btn">
        Simpan
    </button>

    <a href="index.php"
       class="btn-hapus">
        Kembali
    </a>

</form>

</div>

</body>
</html>