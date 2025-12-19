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
  <title>About | Book Store</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<section class="about" id="about">
  <h1 class="heading"><span>about</span> us</h1>

  <div class="row">
    <div class="video-container">
      <video src="../image/buku.mp4" autoplay muted controls></video>
    </div>

    <div class="content">
      <h3>WHY About us??</h3>

      <p>
        karena kami bukan sekadar toko buku, tapi tempat di mana
        cerita, imajinasi, dan pengetahuan bertemu.
      </p>

      <p>
        dari kisah fantasi, aksi, horor, hingga buku pengembangan diri,
        kami ingin memastikan kamu menemukan cerita yang tepat.
      </p>

      <!-- TOMBOL -->
      <div class="btn-group">
        <a href="../adminpanel/products.php" class="btn">Browse Books</a>
        <a href="dashboard.php" class="btn back">⬅ Dashboard</a>
      </div>

    </div>
  </div>
</section>
