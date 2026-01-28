<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] ?? '' !== 'admin') {
    header("Location: ../admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard – Heckers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" href="../assets/img/Heckers_logo.png">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-hero{text-align:center;padding:60px 20px;background:var(--white);}
    .admin-hero h1{font-size:2.5em;color:var(--forest);}
    .admin-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:30px;max-width:1000px;margin:auto;padding:60px 20px;}
    .admin-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:30px;text-align:center;}
    .admin-card i{font-size:2.5em;color:var(--lime);margin-bottom:15px;}
    .admin-card h3{margin-bottom:10px;}
  </style>
</head>
<body>
<header class="fade-in">
  <div class="logo"><img src="../assets/img/Heckers_logo.png" alt="Heckers Logo"></div>
  <nav class="centred-nav">
    <a href="../index.php">Site</a><a href="index.php">Dashboard</a>
    <a href="products.php">Products</a><a href="promotions.php">Promotions</a><a href="events.php">Events</a>
    <div class="nav-right">
      <span>Admin</span>
      <a href="../logout.php" title="Logout"><i class="fa fa-sign-out-alt"></i></a>
    </div>
  </nav>
</header>

<section class="admin-hero fade-in">
  <h1>Admin Dashboard</h1>
  <p>Manage products, promotions and events.</p>
</section>

<section class="admin-grid fade-in">
  <a href="products.php" class="admin-card zoom-in">
    <i class="fa fa-seedling"></i>
    <h3>Products</h3>
    <p>Add / edit / remove plants, tools, décor</p>
  </a>
  <a href="promotions.php" class="admin-card zoom-in">
    <i class="fa fa-tag"></i>
    <h3>Promotions</h3>
    <p>Create discounts and special offers</p>
  </a>
  <a href="events.php" class="admin-card zoom-in">
    <i class="fa fa-calendar"></i>
    <h3>Events</h3>
    <p>Schedule workshops & garden days</p>
  </a>
  <a href="../logout.php" class="admin-card zoom-in">
    <i class="fa fa-sign-out-alt"></i>
    <h3>Logout</h3>
    <p>Exit admin panel</p>
  </a>
</section>

<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-col">
      <img src="../assets/img/Heckers_logo.png" alt="Heckers" class="footer-logo">
      <p>Your green escape starts here. Family-run garden centre since 1985.</p>
      <div class="socials">
        <a href="https://www.facebook.com/HeckerGardenCentre/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/heckersgardencentre/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://www.youtube.com/channel/UCSVmLlPH6Bz3Wq1dqg-F1OA" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="https://wa.me/27789538215" aria-label="Whatsapp"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>
    <div class="footer-col"><h4>Shop</h4><ul>
      <li><a href="../products.php">All Plants</a></li><li><a href="../products.php?cat=5">Garden Tools</a></li>
      <li><a href="../products.php?cat=7">Pots & Planters</a></li><li><a href="../products.php?cat=3">Succulents</a></li>
      <li><a href="../promotions.php">Promotions</a></li></ul></div>
    <div class="footer-col"><h4>Customer Info</h4><ul>
      <li><a href="../about.php">About Us</a></li><li><a href="../faq.php">FAQ</a></li>
      <li><a href="../contact.php">Contact / Find Us</a></li><li><a href="../login.php">My Account</a></li><li><a href="../cart.php">Cart</a></li></ul></div>
    <div class="footer-col"><h4>Contact</h4><ul class="contact-list">
      <li>1 Kirschner Road, Westwood, Boksburg, Gauteng</li><li>+27 11 894 3643</li><li>+27 78 953 8215</li>
      <li>info@heckers.co.za</li><li>Mon-Fri 8:00-17:00 | Sun & PH 8:30-17:00</li></ul></div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2025 Heckers Garden Centre. All rights reserved.</p>
    <p>Sanele Cemane (20232788) | SID522 Scripting Interface Development</p>
  </div>
</footer>
<script src="../assets/js/animations.js"></script>
</body>
</html>