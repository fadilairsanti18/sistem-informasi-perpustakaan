<?php
include "koneksi.php";

$buku = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) total FROM buku"));

$anggota = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) total FROM anggota"));

$kategori = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) total FROM kategori"));

$petugas = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) total FROM petugas"));

$peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) total FROM peminjaman"));

$terbaru = mysqli_query($koneksi,"
SELECT p.*,
a.nama nama_anggota,
b.judul
FROM peminjaman p
JOIN anggota a ON p.anggota_id=a.id_anggota
JOIN buku b ON p.buku_id=b.id_buku
ORDER BY p.id_peminjaman DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
display:flex;
background:#f5f6fa;
}

h1{
    text-align:center;
}

.sidebar{
width:250px;
height:100vh;
background:#6B8E6E;
padding:20px;
color:white;
position:fixed;
}

.sidebar h2{
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
border-radius:8px;
}

.sidebar a:hover{
    background: #3E7B39 (255,255,255,.2);
}

.main{
margin-left:250px;
padding:30px;
width:100%;
}

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
margin-top:20px;
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card h3{
color:#2D5A27;
margin-bottom:10px;
}

.card p{
font-size:30px;
font-weight:bold;
}

.table-box{
margin-top:30px;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:left;
}

th{
    background:#5A7A5D;
    color:white;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>📚 Perpustakaan</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="buku/index.php">📚 Buku</a>
<a href="anggota/index.php">👥 Anggota</a>
<a href="kategori/index.php">🏷 Kategori</a>
<a href="peminjaman/index.php">🔄 Peminjaman</a>

</div>

<div class="main">

<h1>Dashboard Perpustakaan</h1>

<div class="cards">

<div class="card">
<h3>Buku</h3>
<p><?= $buku['total']; ?></p>
</div>

<div class="card">
<h3>Anggota</h3>
<p><?= $anggota['total']; ?></p>
</div>

<div class="card">
<h3>Kategori</h3>
<p><?= $kategori['total']; ?></p>
</div>

<div class="card">
<h3>Peminjaman</h3>
<p><?= $peminjaman['total']; ?></p>
</div>

</div>

<div class="table-box">

<h2>Peminjaman Terbaru</h2>

<br>

<table>

<tr>
<th>Anggota</th>
<th>Buku</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($terbaru)){ ?>

<tr>
<td><?= $row['nama_anggota']; ?></td>
<td><?= $row['judul']; ?></td>
<td><?= $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>