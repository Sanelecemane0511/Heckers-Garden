<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

/* ---------- recent orders ---------- */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC LIMIT 10");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

/* ---------- single order detail if ?order=xxx ---------- */
$orderDetail = null;
if (isset($_GET['order'])) {
    $orderId = (int)$_GET['order'];
    $stmt = $pdo->prepare("SELECT o.*, oi.quantity, oi.price, p.name, p.image
                           FROM orders o
                           JOIN order_items oi ON o.order_id = oi.order_id
                           JOIN products p ON oi.product_id = p.product_id
                           WHERE o.order_id = ? AND o.user_id = ?");
    $stmt->execute([$orderId, $userId]);
    $orderDetail = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Account – Heckers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" href="assets/img/Heckers_logo.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .account-hero{text-align:center;padding:60px 20px;background:var(--white);}
    .account-hero h1{font-size:2.5em;color:var(--forest);}
    .account-grid{display:grid;grid-template-columns:280px 1fr;gap:40px;max-width:1200px;margin:auto;padding:60px 20px;}
    .account-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:30px;}
    .account-card h2{margin-bottom:20px;color:var(--forest);}
    .account-menu{list-style:none;}
    .account-menu li{margin:10px 0;}
    .account-menu a{color:var(--forest);text-decoration:none;font-weight:500;}
    .account-menu a:hover{color:var(--lime);}
    .order-table{width:100%;border-collapse:collapse;margin-top:15px;}
    .order-table th,.order-table td{padding:10px;border-bottom:1px solid #eee;text-align:left;}
    .order-table th{background:var(--mint-bg);}
    .summary-row{display:flex;justify-content:space-between;margin:6px 0;}
    .summary-grand{font-weight:700;font-size:1.2em;border-top:2px solid var(--lime);padding-top:10px;margin-top:10px;}
    @media(max-width:768px){.account-grid{grid-template-columns:1fr;}}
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
      <span>Hi, <?= htmlspecialchars($_SESSION['full_name']) ?></span>
      <a href="logout.php" title="Logout"><i class="fa fa-sign-out-alt"></i></a>
      <a href="wishlist.php" title="Wishlist"><i class="fa fa-heart"></i></a>
      <a href="cart.php" title="Cart"><i class="fa fa-shopping-cart"></i></a>
    </div>
  </nav>
</header>

<section class="account-hero fade-in">
  <h1>My Account</h1>
  <p>Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?>!</p>
</section>

<section class="account-grid fade-in">
  <!-- Side Menu -->
  <aside class="account-card zoom-in">
    <h2>Menu</h2>
    <ul class="account-menu">
      <li><a href="account.php"><i class="fa fa-shopping-bag"></i> My Orders</a></li>
      <li><a href="wishlist.php"><i class="fa fa-heart"></i> Wishlist</a></li>
      <li><a href="account.php?action=details"><i class="fa fa-user"></i> Personal Details</a></li>
      <li><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <div class="account-card zoom-in">
    <?php if (isset($_GET['order']) && $orderDetail): ?>
      <!-- Single Order -->
      <h2>Order #<?= htmlspecialchars($_GET['order']) ?></h2>
      <p><strong>Date:</strong> <?= htmlspecialchars($orderDetail[0]['order_date']) ?></p>
      <p><strong>Status:</strong> <?= htmlspecialchars($orderDetail[0]['status']) ?></p>
      <table class="order-table">
        <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Sub-total</th></tr></thead>
        <tbody>
          <?php $total = 0; foreach ($orderDetail as $row):
            $sub = $row['quantity'] * $row['price']; $total += $sub; ?>
            <tr>
              <td><img src="assets/img/<?= htmlspecialchars($row['image']) ?>" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:4px;vertical-align:middle;margin-right:8px;"><?= htmlspecialchars($row['name']) ?></td>
              <td><?= $row['quantity'] ?></td>
              <td>R <?= number_format($row['price'],2) ?></td>
              <td>R <?= number_format($sub,2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="summary-row summary-grand"><span>Total Paid</span><span>R <?= number_format($total,2) ?></span></div>
      <a href="account.php" class="btn">Back to Orders</a>

    <?php elseif (isset($_GET['action']) && $_GET['action'] === 'details'): ?>
      <!-- Personal Details -->
      <h2>Personal Details</h2>
      <p>Coming soon – update name / email / password.</p>
      <a href="account.php" class="btn">Back</a>

    <?php else: ?>
      <!-- Order History -->
      <h2>Order History</h2>
      <?php if ($orders): ?>
        <table class="order-table">
          <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td>#<?= $o['order_id'] ?></td>
                <td><?= date('d M Y', strtotime($o['order_date'])) ?></td>
                <td>R <?= number_format($o['total_amount'],2) ?></td>
                <td><?= ucfirst($o['status']) ?></td>
                <td><a href="account.php?order=<?= $o['order_id'] ?>" class="btn btn-small">View</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>You haven't placed any orders yet.</p>
        <a href="products.php" class="btn">Start Shopping</a>
      <?php endif; ?>
    <?php endif; ?>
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