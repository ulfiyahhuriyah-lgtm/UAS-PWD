<?php
include "../config/koneksi.php";
$q = mysqli_query($conn, "SELECT * FROM membagicerita ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Cerita</title>
    <link rel="stylesheet" href="../css/bagicerita.css">

    <style>
        body{
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .btn{
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            margin-right: 5px;
        }
        .btn-tambah{ background:#4CAF50; }
        .btn-edit{ background:#2196F3; }
        .btn-hapus{ background:#f44336; }

        .cerita-card{
            background:#f9f9f9;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }
        img{
            max-width:200px;
            display:block;
            margin:10px 0;
        }
        small{
            color:#777;
        }
    </style>
</head>
<body>

<h2>Daftar Cerita Buku</h2>
   <!-- TOMBOL -->
<div class="btn-group">
    <a href="tambahcerita.php" class="btn btn-tambah">+ Tambah Cerita</a>
    <a href="../adminpanel/dashboard.php" class="btn btn-back">⬅ Dashboard</a>
</div>
<hr>


<?php if(mysqli_num_rows($q) > 0){ ?>
    <?php while($d = mysqli_fetch_assoc($q)){ ?>
        <div class="cerita-card">
            <h3><?= $d['judul']; ?></h3>

            <?php if(!empty($d['gambar'])){ ?>
                <img src="../image/<?= $d['gambar']; ?>" alt="gambar">
            <?php } ?>

            <p><?= $d['isi']; ?></p>
            <small><?= $d['tanggal']; ?></small><br><br>

            <a href="editcerita.php?id=<?= $d['id']; ?>" class="btn btn-edit">✏️ Edit</a>
            <a href="hapuscerita.php?id=<?= $d['id']; ?>"
               class="btn btn-hapus"
               onclick="return confirm('Yakin ingin menghapus cerita ini?')">
               🗑️ Hapus
            </a>
        </div>
    <?php } ?>
<?php } else { ?>
    <p>Belum ada cerita.</p>
<?php } ?>

</body>
</html>
