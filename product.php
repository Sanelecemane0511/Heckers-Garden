<?php
session_start();
include 'includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT p.*, c.name AS catname FROM products p JOIN categories c ON p.category_id = c.category_id WHERE p.product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    header("Location: products.php");
    exit;
}

/* related products (same category, exclude current) */
$rel = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND product_id != ? ORDER BY RAND() LIMIT 8");
$rel->execute([$product['category_id'], $id]);
$related = $rel->fetchAll();

/* 5-line description + tips */
$desc = nl2br(htmlspecialchars($product['description']));
$tips = [
    1 => "Water when top 2 cm of soil is dry.\nKeep in bright, indirect light.\nRotate weekly for even growth.\nWipe leaves monthly to remove dust.\nFeed monthly during growing season.",
    2 => "Water sparingly; allow soil to dry completely.\nPlace in bright, direct sunlight.\nAvoid over-potting.\nUse cactus mix for best drainage.\nFeed lightly in spring/summer.",
    3 => "Harvest regularly to encourage bushiness.\nProvide at least 6 hours of sunlight.\nPinch flowers to prolong leaf production.\nUse well-draining soil.\nFeed every 2 weeks with liquid fertiliser.",
    4 => "Sterilise blades after each use.\nStore in a dry place.\nOil pivot point monthly.\nSharpen annually for clean cuts.\nAlways cut at a 45-degree angle.",
    5 => "Store in a cool, dry place.\nKeep bag sealed after opening.\nApply evenly around root zone.\nWater thoroughly after application.\nRe-apply every 6–8 weeks."
];
$tip = $tips[$product['category_id']] ?? "Check product label for specific care instructions.\nStore in a cool, dry place.\nKeep away from children and pets.\nUse as directed for best results.\nContact us for further advice.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> - Heckers</title>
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

<section class="prod-detail fade-in" style="padding:60px 20px;">
    <div class="prod-detail-inner">
        <div class="prod-gallery">
            <img src="assets/img/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>
        <div class="prod-info">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="price">R <?= number_format($product['price'], 2) ?></p>
            <p class="stock-status <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                <?= $product['stock'] > 0 ? 'In stock (' . $product['stock'] . ' available)' : 'Out of stock' ?>
            </p>
            <div class="prod-desc"><?= $desc ?></div>
            <div class="prod-tips"><?= nl2br(htmlspecialchars($tip)) ?></div>
            <?php if ($product['stock'] > 0): ?>
            <form class="qty-box" method="post" action="cart.php">
                <label for="qty">Quantity:</label>
                <input type="number" id="qty" name="qty" value="1" min="1" max="<?= $product['stock'] ?>">
                <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                <button type="submit" name="add" class="btn">Add to Cart</button>
            </form>
            <?php endif; ?>
            <div class="card-buttons">
                <a href="products.php" class="btn">Back to Shop</a>
                <button class="btn wishlist-btn" onclick="addToWishlist(<?= $product['product_id'] ?>)"><i class="fa fa-heart"></i></button>
            </div>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="related fade-in" style="padding:60px 20px;">
    <h2>Related Products</h2>
    <div class="related-grid">
        <?php foreach ($related as $r): ?>
        <div class="product-card zoom-in">
            <img src="assets/img/<?= htmlspecialchars($r['image']) ?>" alt="<?= htmlspecialchars($r['name']) ?>">
            <h3><?= htmlspecialchars($r['name']) ?></h3>
            <p class="card-desc"><?= nl2br(htmlspecialchars(substr($r['description'],0,120))) ?>...</p>
            <p class="card-tips"><?= nl2br(htmlspecialchars(substr($tips[$r['category_id']] ?? '',0,100))) ?>...</p>
            <p>R <?= number_format($r['price'], 2) ?></p>
            <div class="card-buttons">
                <a href="product.php?id=<?= $r['product_id'] ?>" class="btn">View</a>
                <button class="btn wishlist-btn" onclick="addToWishlist(<?= $r['product_id'] ?>)"><i class="fa fa-heart"></i></button>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $r['product_id'] ?>">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" name="add" class="btn">Cart</button>
                </form>
            </div>
            <button class="wishlist-btn top-right" onclick="addToWishlist(<?= $r['product_id'] ?>)" title="Wishlist"><i class="fa fa-heart"></i></button>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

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