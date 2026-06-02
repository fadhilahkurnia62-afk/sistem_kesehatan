<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "sistem_kesehatan"
);

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>