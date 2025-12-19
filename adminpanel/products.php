<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products | Book Store</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<!-- PRODUCTS -->
<section class="products" id="products">
  <h1 class="heading">Our <span>products</span></h1>

  <div class="box-container">

   
       

    <!-- PRODUCT 2 -->
    <div class="box">
      <div class="image">
        <img src="../image/hello.jpg" alt="hello.jpg">
      </div>
      <div class="content">
        <h3>Rp 109.000</h3>
        <div class="price">Diskon Rp 79.200 - 92.648 </div>
        <a href="https://id.shp.ee/ezw2HS3" class="btn">add to cart/Buy now</a>
      </div>
    </div>

    <!--products 3-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/hujan.jpg" alt="hujan.jpg" >
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 92.650</h3>
    <div class="price">Diskon Rp 69.589</div>
    <a href="https://id.shp.ee/jDMHRym" class="btn">add to cart/Buy now </a>
  </div>
</div>


<!--products 4-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/pergi.jpg" alt="pergi.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 105.000 </h3>
    <div class="price">Diskon Rp 84.000</div>
    <a href="https://id.shp.ee/63Gp3mK" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--produtcs 5-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/rasa.jpg" alt="rasa.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 92.650</h3>
    <div class="price">Diskon Rp 69.589</div>
    <a href="https://id.shp.ee/2vZ5omC" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 6-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/tentang kamu.jpg" alt="tentang kamu.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 109.000</h3>
    <div class="price">Diskon Rp 79.570</div>
    <a href="https://id.shp.ee/7Fk4sYf" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 7-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/ayahku bukan pembohong.jpg" alt="ayahku bukan pembohong .jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 95.000</h3>
    <div class="price">Diskon Rp 80.750 - 94.500</div>
    <a href="https://id.shp.ee/tFaNCsg" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 8-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/dia adalah kakakku.jpg" alt="dia adalah kakakku.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 95.000</h3>
    <div class="price">Diskon Rp 84.000</div>
    <a href="https://id.shp.ee/HmjJcQz" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 9-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/download.jpg" alt="download.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 84.150</h3>
    <a href="https://id.shp.ee/nLURbKt" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 10-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/si anak badai.jpg" alt="si anak badai.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 95.000</h3>
    <div class="price">Diskon Rp 85.500</div>
    <a href="https://id.shp.ee/iVKFaAZ" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 11-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/si anak kuat.jpg" alt="si anak kuat.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 99.000</h3>
    <div class="price">Diskon Rp 91.080</div>
    <a href="https://id.shp.ee/ReaHQXJ" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 12-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/si anak pelangi.jpg" alt="si anak pelangi.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 99.000</h3>
    <div class="price">Diskon Rp 94.050</div>
    <a href="https://id.shp.ee/GxnJvoo" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 13-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/si anak pemberani.jpg" alt="si anak pemberani.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 95.000</h3>
    <div class="price">Diskon Rp 71.250</div>
    <a href="https://id.shp.ee/vtWAA79" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 14-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/aku kalah.jpg" alt="aku kalah.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 90.000</h3>
    <div class="price">Diskon Rp44.999</div>
    <a href="https://id.shp.ee/XMraKUq" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 15-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/dompet ayah.jpg" alt="dompet ayah.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 88.000</h3>
    <div class="price">Diskon Rp 79.420</div>
    <a href="https://id.shp.ee/b32Ndrd" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 16-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/seporsi.jpg" alt="seporsi.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 93.000</h3>
    <div class="price">Diskon Rp 75.097</div>
    <a href="https://id.shp.ee/ha4YadY" class="btn">add to cart/Buy now</a>
  </div>
</div>

<!--product 17-->
 <div class="box">
    <span class="discount"></span>
    <div class="image">
      <!--placeholder -->
      <img src="../image/sabtu.jpg" alt="sabtu.jpg" 
      onerror="this.onerror=null;this.
      src='https://placehold.co/400x450/fff/ccc?text=Classic%20Pastel';">
      <div class="icons">
        <a href="#" class="fas fa-heart"></a>
        <a href="#" class="fas fa-shopping-cart"></a>
    </div>
  </div>
  <div class="content">
    <h3>Rp 70.000</h3>
    <div class="price">Diskon Rp 66.500</div>
    <a href="https://id.shp.ee/ttCfbo7" class="btn">add to cart/Buy now</a>
  </div>
</div>

    <!-- TOMBOL -->
      <div class="btn-group">
        <a href="../adminpanel/riview.php" class="btn">riview</a>
        <a href="dashboard.php" class="btn back">⬅ Dashboard</a>
      </div>

  </div>
</section>

</body>
</html>
