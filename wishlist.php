<?php
session_start();
include 'includes/db.php';
/* ---------- SAVE WISHLIST TO SESSION ---------- */
if (isset($_POST['save'])) {
 $list = json_decode($_POST['list'], true);
 $_SESSION['wishlist'] = array_map('intval', $list ?? []);
}
/* ---------- FETCH WISHLIST FROM SESSION ---------- */
$wishlist = $_SESSION['wishlist'] ?? [];
$products = [];
if ($wishlist) {
 $in = str_repeat('?,', count($wishlist) - 1) . '?';
 $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($in)");
 $stmt->execute($wishlist);
 $products = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>My Wishlist - Heckers</title>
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
 <div class="logo"><img src="assets/img/Heckers_logo.png" alt="Heckers Garden
Centre"></div>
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
 <h1>My Wishlist</h1>
 <p>Your saved items</p>
</section>
<section class="wish-container fade-in">
 <?php if ($products): ?>
 <form method="post" action="wishlist.php" id="saveForm" style="display:none;">
 <input type="hidden" name="save" value="1">
 <input type="hidden" name="list" id="listInput">
 </form>
 <div class="wish-grid">
 <?php foreach ($products as $p): ?>
 <div class="product-card zoom-in">
 <img src="assets/img/<?= htmlspecialchars($p['image']) ?>" alt="<?=
htmlspecialchars($p['name']) ?>">
 <h3><?= htmlspecialchars($p['name']) ?></h3>
 <p>R <?= number_format($p['price'], 2) ?></p>
 <div class="card-buttons">
 <a href="product.php?id=<?= $p['product_id'] ?>" class="btn">View</a>
 <button class="btn remove-wish" onclick="removeFromWishlist(<?=
$p['product_id'] ?>)"><i class="fa fa-trash"></i></button>
 <form method="post" action="cart.php" style="display:inline;">
 <input type="hidden" name="id" value="<?= $p['product_id'] ?>">
 <input type="hidden" name="qty" value="1">
 <button type="submit" name="add" class="btn">Cart</button>
 </form>
 </div>
 </div>
 <?php endforeach; ?>
 </div>
 <?php else: ?>
 <div class="empty-wish fade-in">
 <h2>Your wishlist is empty</h2>
 <p><a href="products.php" class="btn">Browse Products</a></p>
 </div>
 <?php endif; ?>
</section>
<div id="popup" class="popup"></div>
<script>
function removeFromWishlist(id){
 let w = JSON.parse(localStorage.getItem('heckers_wishlist') || '[]');
 w = w.filter(i => i != id);
 localStorage.setItem('heckers_wishlist', JSON.stringify(w));
 document.getElementById('listInput').value = JSON.stringify(w);
 document.getElementById('saveForm').submit();
}
function pinkPopup(msg){
 const p = document.getElementById('popup');
 p.textContent = msg;
 p.classList.add('show');
 setTimeout(() => p.classList.remove('show'), 10000);
}
// save current localStorage to PHP on page load
(function(){
 let list = JSON.parse(localStorage.getItem('heckers_wishlist') || '[]');
 if (list.length) {
 document.getElementById('listInput').value = JSON.stringify(list);
 document.getElementById('saveForm').submit();
 }
})();
</script>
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
 <p>Sanele Cemane (20232788) | SID522 Scripting Interface Development</p>
 </div>
</footer>
<script src="assets/js/animations.js"></script>
</body>
</html>