<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM membagicerita ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cerita Buku</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<section class="products" id="cerita">
  <h1 class="heading">Cerita <span>Buku</span></h1>

  <div class="box-container">

    <?php while($row = mysqli_fetch_assoc($query)) { ?>
      <div class="box">
        <div class="image">
          <img src="../uploads/<?= $row['gambar']; ?>" alt="cerita">
        </div>

        <div class="content">
          <h3><?= $row['judul']; ?></h3>
          <p><?= substr($row['cerita'], 0, 120); ?>...</p>

          <a href="detailcerita.php?id=<?= $row['id']; ?>" class="btn">
            Baca Cerita
          </a>
        </div>
      </div>
    <?php } ?>

  </div>
</section>

</body>
</html>
