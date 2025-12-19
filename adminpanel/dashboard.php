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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>


<body>

  <div class="sidebar">
    <h2>Menu ^0^ </h2>
    <ul>
      <li><a href="about.php" class="active">About</a></li>
      <li><a href="Products.php" class="active">Products</a></li>
      <li><a href="riview.php" class="active">Riview</a></li>
      <li><a href="../admin/membagicerita.php" class="active">membagi cerita</a></li>
      <li><a href="login.php" class="active">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
   <div class="main-content">
  <header class="welcome">
    <h1>Welcome to Book Store 📖</h1>
    <p>
      Tempat di mana cerita, imajinasi, dan ketenangan bertemu.
    </p>
  </header>

<div class="card">
  <h3>📖 Jelajahi Dunia Cerita</h3>
  <p>
    Temukan buku favoritmu dari berbagai genre  
    yang siap menemani hari-harimu 💕
  </p>
</div>



</body>
</html>
