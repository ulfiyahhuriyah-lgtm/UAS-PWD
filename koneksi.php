<?php

$servername ="localhost";
$database ="toko_buku";
$username ="root";
$password = "";

//buat koneksi database
$conn = mysqli_connect($servername,$username,$password,$database);

//cek koneksi

if (!$conn) {
    die("koneksi gagal".mysqli_connect_error());
}

$conn = mysqli_connect("localhost", "root", "", "toko_buku");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>

<
