<?php

$koneksi = new mysqli(
    "localhost",
    "root",
    "",
    "perpustakaan_dbs"
);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

?>