<?php
include "../config/koneksi.php";

$id = $_GET['id'];

// hapus gambar (jika ada)
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM membagicerita WHERE id='$id'"));
if($data['gambar'] != "" && file_exists("../image/".$data['gambar'])){
    unlink("../image/".$data['gambar']);
}

// hapus data
mysqli_query($conn, "DELETE FROM membagicerita WHERE id='$id'");

header("Location: membagicerita.php");
exit;
