<?php
session_start();
include 'includes/db.php';
/* ---------- ADD TO CART ---------- */
if (isset($_POST['add'])) {
 $id = (int)$_POST['id'];
 $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
 $stmt = $pdo->prepare("SELECT product_id, name, price, stock FROM products
WHERE product_id = ?");
 $stmt->execute([$id]);
 $prod = $stmt->fetch();
 if ($prod && $qty > 0 && $qty <= $prod['stock']) {
 if (isset($_SESSION['cart'][$id])) {
 $_SESSION['cart'][$id] += $qty;
 } else {
 $_SESSION['cart'][$id] = $qty;
 }
 echo '<script>window.addEventListener("load", () => pinkPopup("Added to
cart"));</script>';
 }
 header("Location: cart.php");
 exit;
}
/* ---------- UPDATE QUANTITY ---------- */
if (isset($_POST['update'])) {
 foreach ($_POST['qty'] as $id => $qty) {
 $qty = (int)$qty;
 if ($qty <= 0) {
 unset($_SESSION['cart'][$id]);
 } else {
 $_SESSION['cart'][$id] = $qty;
 }
 }
 header("Location: cart.php");
 exit;
}
/* ---------- REMOVE ITEM ---------- */
if (isset($_GET['remove'])) {
 $id = (int)$_GET['remove'];
 unset($_SESSION['cart'][$id]);
 header("Location: cart.php");
 exit;
}
/* ---------- BUILD CART ---------- */
$cart = [];
$subTotal = 0;
if (!empty($_SESSION['cart'])) {
 $ids = array_keys($_SESSION['cart']);
 $in = str_repeat('?,', count($ids) - 1) . '?';
 $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($in)");
 $stmt->execute($ids);
 $products = $stmt->fetchAll();
 foreach ($products as $p) {
 $qty = $_SESSION['cart'][$p['product_id']];
 $itemTotal = $qty * $p['price'];
 $subTotal += $itemTotal;
 $cart[] = [
 'id' => $p['product_id'],
 'name' => $p['name'],
 'price' => $p['price'],
 'qty' => $qty,
 'itemTotal' => $itemTotal,
 'image' => $p['image'],
 'stock' => $p['stock']
 ];
 }
}
/* ---------- CALCULATE TOTALS ---------- */
$vatRate = 0.15; // 15 % VAT
$delivery = 65.00; // flat delivery
$promoDiscount = 0; // promo code placeholder
if (isset($_POST['promo'])) {
 $code = trim($_POST['promo']);
 if (strtoupper($code) === 'SAVE10') {
 $promoDiscount = $subTotal * 0.10;
 }
}
$vat = ($subTotal - $promoDiscount) * $vatRate;
$grandTotal = ($subTotal - $promoDiscount) + $vat + $delivery;
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Shopping Cart - Heckers</title>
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
 <h1>Your Shopping Cart</h1>
 <p>Review your items</p>
</section>
<section class="cart-container fade-in" style="padding:60px 20px;">
 <?php if ($cart): ?>
 <form method="post" action="cart.php">
 <div class="cart-list">
 <?php foreach ($cart as $item): ?>
 <div class="cart-card zoom-in">
 <img src="assets/img/<?= htmlspecialchars($item['image']) ?>" alt="<?=
htmlspecialchars($item['name']) ?>">
 <div class="cart-info">
 <h3><?= htmlspecialchars($item['name']) ?></h3>
 <p>Unit Price: R <?= number_format($item['price'], 2) ?></p>
 <p>Sub-total: R <?= number_format($item['itemTotal'], 2) ?></p>
 </div>
 <div class="cart-actions">
 <input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty']
?>" min="0" max="<?= $item['stock'] ?>">
 <button type="submit" name="update" class="btn
btn-small">Update</button>
 <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-small
remove">Remove</a>
 </div>
 </div>
 <?php endforeach; ?>
 </div>
 </form>
 <div class="cart-totals fade-in">
 <div class="row">
 <span>Sub-total:</span>
 <span>R <?= number_format($subTotal, 2) ?></span>
 </div>
 <?php if ($promoDiscount > 0): ?>
 <div class="row">
 <span>Promo discount:</span>
 <span>- R <?= number_format($promoDiscount, 2) ?></span>
 </div>
 <?php endif; ?>
 <div class="row">
 <span>VAT (15%):</span>
 <span>R <?= number_format($vat, 2) ?></span>
 </div>
 <div class="row">
 <span>Delivery:</span>
 <span>R <?= number_format($delivery, 2) ?></span>
 </div>
 <div class="row grand">
 <span>Grand Total:</span>
 <span>R <?= number_format($grandTotal, 2) ?></span>
 </div>
 <form method="post" class="promo-box">
 <input type="text" name="promo" placeholder="Promo code" value="<?=
htmlspecialchars($_POST['promo'] ?? '') ?>">
 <button type="submit">Apply</button>
 </form>
 </div>
 <div style="text-align:center; margin-top:30px;">
 <a href="products.php" class="btn">Continue Shopping</a>
 <a href="checkout.php" class="btn purple-btn">Proceed to Checkout</a>
 </div>
 <?php else: ?>
 <div class="empty-cart fade-in">
 <h2>Your cart is empty</h2>
 <p><a href="products.php" class="btn">Start Shopping</a></p>
 </div>
 <?php endif; ?>
</section>
<div id="popup" class="popup"></div>
<script src="assets/js/animations.js"></script>
<script>
function pinkPopup(msg){
 const p = document.getElementById('popup');
 p.textContent = msg;
 p.classList.add('show');
 setTimeout(() => p.classList.remove('show'), 10000);
}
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