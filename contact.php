<?php
session_start();
include 'includes/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $text  = trim($_POST['message']);
    if ($name && $email && $text) {
        // simple save to new table contact_msgs (create if not exists)
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_msgs (
            msg_id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100),
            email VARCHAR(100),
            message TEXT,
            sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        $stmt = $pdo->prepare("INSERT INTO contact_msgs (name,email,message) VALUES (?,?,?)");
        $stmt->execute([$name, $email, $text]);
        $msg = 'Thank you! Your message has been sent.';
    } else {
        $msg = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact – Heckers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" href="assets/img/Heckers_logo.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .contact-hero{text-align:center;padding:60px 20px;background:var(--white);}
    .contact-hero h1{font-size:2.5em;color:var(--forest);}
    .contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;max-width:1000px;margin:auto;padding:60px 20px;}
    .contact-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:40px;}
    .contact-card h2{margin-bottom:20px;color:var(--forest);}
    .contact-card label{display:block;margin:12px 0 4px;font-weight:500;}
    .contact-card input,.contact-card textarea{width:100%;padding:10px;border:1px solid var(--forest);border-radius:4px;}
    .contact-card button{width:100%;margin-top:20px;}
    .map-container iframe{width:100%;height:300px;border-radius:var(--radius);}
    .contact-list{list-style:none;line-height:2;}
    .contact-list li i{width:20px;color:var(--lime);}
    @media(max-width:768px){.contact-grid{grid-template-columns:1fr;}}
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

<section class="contact-hero fade-in">
  <h1>Contact Us</h1>
  <p>We'd love to hear from you. Send a message or visit our centre.</p>
</section>

<section class="contact-grid fade-in">
  <!-- Contact Form Card -->
  <div class="contact-card zoom-in">
    <h2><i class="fa fa-envelope"></i> Send a Message</h2>
    <?php if ($msg): ?>
      <div class="<?= strpos($msg,'Thank')!==false?'success':'error' ?>" style="padding:10px;border-radius:4px;margin-bottom:15px;">
        <?= htmlspecialchars($msg) ?>
      </div>
    <?php endif; ?>
    <form method="post" novalidate>
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5" required></textarea>
      <button type="submit" class="btn">Send Message</button>
    </form>
  </div>

  <!-- Contact Details Card -->
  <div class="contact-card zoom-in">
    <h2><i class="fa fa-map-marker-alt"></i> Visit Us</h2>
    <ul class="contact-list">
      <li><i class="fa fa-road"></i> 1 Kirschner Road, Westwood, Boksburg</li>
      <li><i class="fa fa-phone"></i> +27 11 894 3643  |  +27 78 953 8215</li>
      <li><i class="fa fa-envelope"></i> info@heckers.co.za</li>
      <li><i class="fa fa-clock"></i> Mon-Fri 8:00-17:00  |  Sun & PH 8:30-17:00</li>
    </ul>
    <div class="map-container">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3585.123456!2d28.123456!3d-26.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjnCsDA3JzI2LjQiUyAyOMKwMDcnMjMuNCJF!5e0!3m2!1sen!2sza!4v1234567890" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>
</section>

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