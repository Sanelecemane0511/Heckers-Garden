<?php
session_start();
include 'includes/db.php';
/* 10 pet-safe plants from DB */
$stmt = $pdo->query("SELECT * FROM products WHERE category_id = 10 ORDER BY name");
$plants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pet-Friendly Plants – Heckers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" href="assets/img/Heckers_logo.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .pet-hero{text-align:center;padding:60px 20px;background:var(--white);}
    .pet-hero h1{font-size:2.5em;color:var(--forest);}
    .pet-hero p{font-size:1.1em;max-width:600px;margin:10px auto 30px;}
    .pet-grid{display:flex;flex-wrap:wrap;gap:25px;justify-content:center;padding:40px 20px;}
    .pet-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);width:260px;padding:20px;text-align:center;}
    .pet-card img{width:100%;height:200px;object-fit:cover;border-radius:8px;}
    .pet-card h3{margin:15px 0 10px;font-size:1.2em;}
    .pet-card p{font-size:.85em;color:var(--slate);height:60px;overflow:hidden;}
    .pet-card .btn{width:100%;margin-top:10px;}
    .tips-card{background:var(--mint-bg);border-left:4px solid var(--lime);padding:20px;margin:40px auto;max-width:800px;border-radius:8px;}
    .tips-card h2{margin-bottom:10px;color:var(--forest);}
    .tips-card ul{margin-left:20px;line-height:1.8;}
  </style>
</head>
<body>
<header class="fade-in">
  <div class="logo"><img src="assets/img/Heckers_logo.png" alt="Heckers Logo"></div>
  <nav class="centred-nav">
    <a href="index.php">Home</a><a href="products.php">Shop</a><a href="promotions.php">Promotions</a>
    <a href="events.php">Events</a><a href="pet-friendly.php">Pet Friendly</a><a href="contact.php">Contact</a>
    <a href="login.php">Customer Login</a><a href="admin_login.php">Admin Login</a>
    <div class="nav-right">
      <a href="wishlist.php" title="Wishlist"><i class="fa fa-heart"></i></a>
      <a href="cart.php" title="Cart"><i class="fa fa-shopping-cart"></i></a>
    </div>
  </nav>
</header>

<section class="pet-hero fade-in">
  <h1>Pet-Friendly Plants</h1>
  <p>Safe for cats, dogs and curious paws. Bring nature indoors without worry.</p>
  <a href="#plants" class="btn-bounce">Browse Collection</a>
</section>

<section id="plants" class="pet-grid fade-in">
  <?php foreach ($plants as $p): ?>
  <div class="pet-card zoom-in">
    <img src="assets/img/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
    <h3><?= htmlspecialchars($p['name']) ?></h3>
    <p><?= nl2br(htmlspecialchars(substr($p['description'],0,90))) ?>...</p>
    <p><strong>R <?= number_format($p['price'],2) ?></strong></p>
    <a href="product.php?id=<?= $p['product_id'] ?>" class="btn">View Product</a>
  </div>
  <?php endforeach; ?>
</section>

<div class="tips-card fade-in">
  <h2><i class="fa fa-paw"></i> Pet-Safe Tips</h2>
  <ul>
    <li>Even non-toxic plants can cause mild tummy upset if chewed – place them out of reach if your pet is a nibbler.</li>
    <li>Clean leaves regularly to remove dust and possible fertiliser residue.</li>
    <li>Use organic, pet-safe fertilisers only.</li>
    <li>Provide cat grass or catnip as a safe alternative for cats who love to chew.</li>
  </ul>
</div>

<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-col">
      <img src="assets/img/Heckers_logo.png" alt="Heckers" class="footer-logo">
      <p>Your green escape starts here. Family-run garden centre since 1985.</p>
      <div class="socials">
        <a href="https://www.facebook.com/HeckerGardenCentre/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/heckersgardencentre/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://www.youtube.com/channel/UCSVmLlPH6Bz3Wq1dqg-F1OA" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="https://wa.me/27789538215" aria-label="Whatsapp"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>
    <div class="footer-col"><h4>Shop</h4><ul>
      <li><a href="products.php">All Plants</a></li><li><a href="products.php?cat=5">Garden Tools</a></li>
      <li><a href="products.php?cat=7">Pots & Planters</a></li><li><a href="products.php?cat=3">Succulents</a></li>
      <li><a href="promotions.php">Promotions</a></li></ul></div>
    <div class="footer-col"><h4>Customer Info</h4><ul>
      <li><a href="about.php">About Us</a></li><li><a href="faq.php">FAQ</a></li>
      <li><a href="contact.php">Contact / Find Us</a></li><li><a href="login.php">My Account</a></li><li><a href="cart.php">Cart</a></li></ul></div>
    <div class="footer-col"><h4>Contact</h4><ul class="contact-list">
      <li>1 Kirschner Road, Westwood, Boksburg, Gauteng</li><li>+27 11 894 3643</li><li>+27 78 953 8215</li>
      <li>info@heckers.co.za</li><li>Mon-Fri 8:00-17:00 | Sun & PH 8:30-17:00</li></ul></div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 Heckers Garden Centre. All rights reserved.</p>
    <p>Sanele Cemane (20232788) | SID522 Scripting Interface Development</p>
  </div>
</footer>
<script src="assets/js/animations.js"></script>
</body>
</html>