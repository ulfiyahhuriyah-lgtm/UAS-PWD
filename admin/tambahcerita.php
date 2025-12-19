<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../config/koneksi.php";

if(isset($_POST['simpan'])){
    $judul   = $_POST['judul'];
    $isi     = $_POST['isi'];
    $tanggal = date('Y-m-d');

    $gambar = "";
    if(!empty($_FILES['gambar']['name'])){
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar = uniqid('img_').'.'.$ext;

        if(!move_uploaded_file($_FILES['gambar']['tmp_name'], "../image/".$gambar)){
            die("Upload gambar gagal");
        }
    }

    $query = mysqli_query($conn,"
        INSERT INTO membagicerita (judul, isi, gambar, tanggal)
        VALUES ('$judul','$isi','$gambar','$tanggal')
    ");

    if(!$query){
        die("GAGAL SIMPAN: " . mysqli_error($conn));
    }

    header("Location: membagicerita.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Cerita</title>
    <link rel="stylesheet" href="../css/bagicerita.css">
</head>

<body>

<!-- TOMBOL KEMBALI -->
<div style="width:420px;margin:30px auto 0;">
    <a href="membagicerita.php" class="btn btn-back">⬅ Kembali ke membagi cerita</a>
</div>

<div class="container">
    <h2>Tambah Cerita Buku</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Judul</label>
        <input type="text" name="judul" required>

        <label>Isi Cerita</label>
        <textarea name="isi" required></textarea>

        <label>Gambar</label>
        <input type="file" name="gambar">

        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>

</body>
</html>
