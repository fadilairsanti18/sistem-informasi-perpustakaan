<?php

include '../koneksi.php';

$nama = $_POST['nama_kategori'];
$deskripsi = $_POST['deskripsi'];

$sql = "INSERT INTO kategori(nama_kategori, deskripsi)
        VALUES('$nama','$deskripsi')";

$query = mysqli_query($koneksi,$sql);

if($query){
    header("Location: index.php");
}else{
    echo "Gagal menyimpan data";
}

?>