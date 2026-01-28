<?php
session_start();
include 'includes/db.php';
$tips = [
 1 => "Water when top 2 cm dry.\nBright indirect light.",
 2 => "Water sparingly.\nFull sun.",
 3 => "Harvest often.\n6 h sunlight.",
 4 => "Sterilise blades.\nStore dry.",
 5 => "Even application.\nWater after."
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Heckers Garden Centre</title>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300
;500;700&display=swap" rel="stylesheet">
 <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css ">
 <link rel="icon" href="assets/img/Heckers_logo.png">
 <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="fade-in">
 <div class="logo"><img src="assets/img/Heckers_logo.png" alt="Heckers
Logo"></div>
 <nav class="centred-nav">
 <a href="index.php">Home</a>
 <a href="products.php">Shop</a>
 <a href="promotions.php">Promotions</a>
 <a href="events.php">Events</a>
 <a href="pet-friendly.php">Pet Friendly</a>
 <a href="contact.php">Contact</a>
 <a href="login.php">Customer Login</a>
 <a href="admin_login.php">Admin Login</a>
 <div class="nav-right">
 <a href="wishlist.php" title="Wishlist"><i class="fa fa-heart"></i></a>
 <a href="cart.php" title="Cart"><i class="fa fa-shopping-cart"></i></a>
 </div>
 </nav>
</header>
<section class="hero fade-in">
 <h1>Welcome to Heckers Garden Centre</h1>
 <p>Your green escape starts here.</p>
 <a href="products.php" class="btn-bounce">Shop Now</a>
</section>
<section class="featured fade-in" style="padding:60px 20px;">
 <h2>Featured Products</h2>
 <div class="product-grid">
 <?php
 $stmt = $pdo->query("SELECT * FROM products");
 while ($row = $stmt->fetch()):
 $tip = $tips[$row['category_id']] ?? 'Check label for care.';
 $short = substr($row['description'], 0, 120) . '...';
 ?>
 <div class="product-card zoom-in">
 <img src="assets/img/<?= htmlspecialchars($row['image']) ?>" alt="<?=
htmlspecialchars($row['name']) ?>">
 <h3><?= htmlspecialchars($row['name']) ?></h3>
 <p class="card-desc"><?= nl2br(htmlspecialchars($short)) ?></p>
 <p class="card-tips"><?= nl2br(htmlspecialchars(substr($tip, 0, 80))) ?></p>
 <p>R <?= number_format($row['price'], 2) ?></p>
 <div class="card-buttons">
 <a href="product.php?id=<?= $row['product_id'] ?>" class="btn">View</a>
 <button class="btn wishlist-btn" onclick="addToWishlist(<?= $row['product_id']
?>)"><i class="fa fa-heart"></i></button>
 <form method="post" action="cart.php" style="display:inline;">
 <input type="hidden" name="id" value="<?= $row['product_id'] ?>">
 <input type="hidden" name="qty" value="1">
 <button type="submit" name="add" class="btn">Cart</button>
 </form>
 </div>
 <button class="wishlist-btn top-right" onclick="addToWishlist(<?=
$row['product_id'] ?>)" title="Wishlist"><i class="fa fa-heart"></i></button>
 </div>
 <?php endwhile; ?>
 </div>
</section>
<footer class="site-footer">
 <div class="footer-container">
 <div class="footer-col">
 <img src="assets/img/Heckers_logo.png" alt="Heckers" class="footer-logo">
 <p>Your green escape starts here. Family-run garden centre since 1985.</p>
 <div class="socials">
 <a href="https://www.facebook.com/HeckerGardenCentre/ "
aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
 <a href="https://www.instagram.com/heckersgardencentre/ "
aria-label="Instagram"><i class="fab fa-instagram"></i></a>
 <a href="https://www.youtube.com/channel/UCSVmLlPH6Bz3Wq1dqg-F1OA "
aria-label="YouTube"><i class="fab fa-youtube"></i></a>
 <a href="https://wa.me/27789538215 " aria-label="Whatsapp"><i class="fab
fa-whatsapp"></i></a>
 </div>
 </div>
 <div class="footer-col">
 <h4>Shop</h4>
 <ul>
 <li><a href="products.php">All Plants</a></li>
 <li><a href="products.php?cat=5">Garden Tools</a></li>
 <li><a href="products.php?cat=7">Pots & Planters</a></li>
 <li><a href="products.php?cat=3">Succulents</a></li>
 <li><a href="promotions.php">Promotions</a></li>
 </ul>
 </div>
 <div class="footer-col">
 <h4>Customer Info</h4>
 <ul>
 <li><a href="about.php">About Us</a></li>
 <li><a href="faq.php">FAQ</a></li>
 <li><a href="contact.php">Contact / Find Us</a></li>
 <li><a href="login.php">My Account</a></li>
 <li><a href="cart.php">Cart</a></li>
 </ul>
 </div>
 <div class="footer-col">
 <h4>Contact</h4>
 <ul class="contact-list">
 <li>1 Kirschner Road, Westwood, Boksburg, Gauteng</li>
 <li>+27 11 894 3643</li>
 <li>+27 78 953 8215</li>
 <li>info@heckers.co.za</li>
 <li>Monday - Friday: 8:00am - 5:00 pm | Sunday & Public Holidays: 8:30am –
5:00pm</li>
 </ul>
 </div>
 </div>
 <div class="footer-bottom">
 <p>&copy; 2025 Heckers Garden Centre. All rights reserved.</p>
 </div>
</footer>
<script src="assets/js/animations.js"></script>
<script>
function addToWishlist(id){
 let w = JSON.parse(localStorage.getItem('heckers_wishlist') || '[]');
 if (!w.includes(id)){
 w.push(id);
 localStorage.setItem('heckers_wishlist', JSON.stringify(w));
 // pink popup
 const p = document.createElement('div');
 p.className = 'popup show';
 p.textContent = 'Added to wishlist';
 document.body.appendChild(p);
 setTimeout(() => p.remove(), 10000);
 }
}
</script>
</body>
</html>