<?php
session_start();
include 'includes/db.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

/* ---------- re-use cart totals from cart.php ---------- */
$subTotal = 0;
$ids = array_keys($_SESSION['cart']);
$in  = str_repeat('?,', count($ids) - 1) . '?';
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($in)");
$stmt->execute($ids);
$products = $stmt->fetchAll();
foreach ($products as $p) {
    $qty = $_SESSION['cart'][$p['product_id']];
    $subTotal += $qty * $p['price'];
}
$vatRate = 0.15;
$delivery = 65.00;
$promoDiscount = $_SESSION['promo_discount'] ?? 0;
$vat = ($subTotal - $promoDiscount) * $vatRate;
$grandTotal = ($subTotal - $promoDiscount) + $vat + $delivery;

/* ---------- on submit ---------- */
$orderId = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $city     = trim($_POST['city']);
    $postal   = trim($_POST['postal']);

    if ($fullName && $email && $address) {
        $userId = $_SESSION['user_id'] ?? null;
        $pdo->beginTransaction();
        // orders
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, full_name, email, phone, address, city, postal, total_amount, status) VALUES (?,?,?,?,?,?,?,?,'pending')");
        $stmt->execute([$userId, $fullName, $email, $phone, $address, $city, $postal, $grandTotal]);
        $orderId = $pdo->lastInsertId();
        // order_items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
        foreach ($products as $p) {
            $qty = $_SESSION['cart'][$p['product_id']];
            $stmt->execute([$orderId, $p['product_id'], $qty, $p['price']]);
        }
        $pdo->commit();
        // clear cart
        unset($_SESSION['cart']);
        unset($_SESSION['promo_discount']);
        header("Location: account.php?order=$orderId");
        exit;
    } else {
        $error = 'Please complete all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout – Heckers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" href="assets/img/Heckers_logo.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .checkout-hero{text-align:center;padding:60px 20px;background:var(--white);}
    .checkout-hero h1{font-size:2.5em;color:var(--forest);}
    .checkout-grid{display:grid;grid-template-columns:1fr 380px;gap:40px;max-width:1200px;margin:auto;padding:60px 20px;}
    .checkout-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:30px;}
    .checkout-card h2{margin-bottom:20px;color:var(--forest);}
    .checkout-card label{display:block;margin:12px 0 4px;font-weight:500;}
    .checkout-card input{width:100%;padding:10px;border:1px solid var(--forest);border-radius:4px;}
    .checkout-card button{width:100%;margin-top:20px;}
    .order-summary{background:var(--mint-bg);border-radius:var(--radius);padding:20px;margin-bottom:20px;}
    .order-summary h3{margin-bottom:15px;}
    .summary-row{display:flex;justify-content:space-between;margin:6px 0;}
    .summary-grand{font-weight:700;font-size:1.2em;border-top:2px solid var(--lime);padding-top:10px;margin-top:10px;}
    @media(max-width:768px){.checkout-grid{grid-template-columns:1fr;}}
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

<section class="checkout-hero fade-in">
  <h1>Secure Checkout</h1>
  <p>Almost there – confirm your details and place your order.</p>
</section>

<section class="checkout-grid fade-in">
  <!-- Billing Form -->
  <div class="checkout-card zoom-in">
    <h2><i class="fa fa-credit-card"></i> Billing Details</h2>
    <?php if (!empty($error)): ?>
      <div class="error" style="background:var(--hot-pink);color:#fff;padding:10px;border-radius:4px;margin-bottom:15px;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" novalidate>
      <label for="full_name">Full Name *</label>
      <input type="text" id="full_name" name="full_name" required>
      <label for="email">Email Address *</label>
      <input type="email" id="email" name="email" required>
      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone">
      <label for="address">Street Address *</label>
      <input type="text" id="address" name="address" required>
      <label for="city">City *</label>
      <input type="text" id="city" name="city" required>
      <label for="postal">Postal Code *</label>
      <input type="text" id="postal" name="postal" required>
      <button type="submit" class="btn">Place Order</button>
    </form>
  </div>

  <!-- Order Summary -->
  <div class="checkout-card zoom-in">
    <h2><i class="fa fa-box"></i> Order Summary</h2>
    <div class="order-summary">
      <h3>Items</h3>
      <?php foreach ($products as $p):
        $qty = $_SESSION['cart'][$p['product_id']];
        $item = $qty * $p['price']; ?>
        <div class="summary-row">
          <span><?= htmlspecialchars($p['name']) ?> x<?= $qty ?></span>
          <span>R <?= number_format($item,2) ?></span>
        </div>
      <?php endforeach; ?>
      <div class="summary-row"><span>Sub-total</span><span>R <?= number_format($subTotal,2) ?></span></div>
      <?php if ($promoDiscount): ?>
        <div class="summary-row"><span>Promo discount</span><span>- R <?= number_format($promoDiscount,2) ?></span></div>
      <?php endif; ?>
      <div class="summary-row"><span>VAT (15%)</span><span>R <?= number_format($vat,2) ?></span></div>
      <div class="summary-row"><span>Delivery</span><span>R <?= number_format($delivery,2) ?></span></div>
      <div class="summary-row summary-grand"><span>Grand Total</span><span>R <?= number_format($grandTotal,2) ?></span></div>
    </div>
    <p style="font-size:.8em;color:var(--slate);margin-top:15px;">* Payment on collection / EFT – no card details stored.</p>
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