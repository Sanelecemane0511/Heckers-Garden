<?php
include 'includes/db.php';
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Events - Heckers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="assets/img/Heckers_logo.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="fade-in">
    <div class="logo"><img src="assets/img/Heckers_logo.png" alt="Heckers Garden Centre"></div>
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

<section class="event-list fade-in" style="padding:60px 20px;">
    <h2>Upcoming Events</h2>
    <div class="event-grid">
        <?php foreach ($events as $e):
            $date = new DateTime($e['event_date']);
            $full = $date->format('l, d M Y \a\t H:i');
        ?>
        <div class="event-card zoom-in">
            <img src="assets/img/<?= htmlspecialchars($e['image']) ?>" alt="<?= htmlspecialchars($e['title']) ?>">
            <h3><?= htmlspecialchars($e['title']) ?></h3>
            <p><?= nl2br(htmlspecialchars($e['description'])) ?></p>
            <p class="date"><?= $full ?></p>
            <p class="location"><?= htmlspecialchars($e['location']) ?></p>
            <p class="seats"><?= $e['max_seats'] ?> seats max</p>
            <a href="event_signup.php?id=<?= $e['event_id'] ?>" class="btn">Sign Up</a>
        </div>
        <?php endforeach; ?>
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
                <li>Monday - Friday: 8:00am - 5:00 pm | Sunday & Public Holidays: 8:30am – 5:00pm</li>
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