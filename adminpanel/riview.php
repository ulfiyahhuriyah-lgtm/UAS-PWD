<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Review | Book Review</title>

  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>


<!-- REVIEW SECTION -->
<section class="review">
  <h1 class="heading">Customer <span>Review</span></h1>

  <div class="box-container">
    <!-- TOMBOL -->
      <div class="btn-group">
        <a href="../admin/membagicerita.php" class="btn">membagi cerita</a>
        <a href="dashboard.php" class="btn back">⬅ Dashboard</a>
      </div>

    <!-- CARD 1 -->
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
      </div>

      <p>
        Koleksi bukunya lengkap dan up to date.
        Cerita-ceritanya seru dan bikin betah baca lama.
        Admin juga ramah dan responsnya cepat.
      </p>

      <div class="user">
        <img src="p.jpg"
          onerror="this.onerror=null;this.src='https://placehold.co/100x100/fef8fb/e84393?text=U';">
        <h3>Linda</h3>
        <span>Book Lover</span>
      </div>

      <span class="fas fa-quote-right"></span>
    </div>

    <!-- CARD 2 -->
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
      </div>

      <p>
        Bukunya original, pengiriman cepat,
        dan packaging rapi banget.
        Recommended!
      </p>

      <div class="user">
        <img src="m.jpg"
          onerror="this.onerror=null;this.src='https://placehold.co/100x100/fef8fb/e84393?text=U';">
        <h3>An</h3>
        <span>Loyal Customer</span>
      </div>

      <span class="fas fa-quote-right"></span>
    </div>

    <!-- CARD 3 -->
    <div class="box">
      <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
      </div>

      <p>
        semua buku disini lengkappp jadi Recommended bangett dehhh
      </p>

      <div class="user">
        <img src="m.jpg"
          onerror="this.onerror=null;this.src='https://placehold.co/100x100/fef8fb/e84393?text=U';">
        <h3>fia</h3>
        <span>gemar membaca</span>
      </div>

      <span class="fas fa-quote-right"></span>
    </div>

  </div>
</section>

</body>
</html>
