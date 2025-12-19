<?php
include "../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM membagicerita WHERE id='$id'"));

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $isi   = $_POST['isi'];

    if(!empty($_FILES['gambar']['name'])){
        $gambar = uniqid()."_".$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../image/".$gambar);

        mysqli_query($conn, "
            UPDATE membagicerita SET
            judul='$judul',
            isi='$isi',
            gambar='$gambar'
            WHERE id='$id'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE membagicerita SET
            judul='$judul',
            isi='$isi'
            WHERE id='$id'
        ");
    }

    header("Location: membagicerita.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Cerita</title>
    <link rel="stylesheet" href="../css/bagicerita.css">

</head>
<body>

<div class="container">
    <h2>Edit Cerita</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Judul</label>
        <input type="text" name="judul" value="<?= $data['judul']; ?>" required>

        <label>Isi Cerita</label>
        <textarea name="isi" required><?= $data['isi']; ?></textarea>

        <label>Gambar (kosongkan jika tidak diganti)</label>
        <input type="file" name="gambar">

        <button type="submit" name="update">Update</button>
    </form>
</div>

</body>

</html>
