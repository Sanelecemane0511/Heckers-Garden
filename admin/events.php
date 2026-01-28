<?php
session_start();
include '../includes/db.php';
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../admin_login.php");
    exit;
}

/* ---------- CRUD ---------- */
// DELETE
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $pdo->prepare("DELETE FROM events WHERE event_id = ?")->execute([$id]);
    header("Location: events.php");
    exit;
}
// ADD / EDIT
if (isset($_POST['save'])) {
    $id      = (int)($_POST['event_id'] ?? 0);
    $title   = trim($_POST['title']);
    $desc    = trim($_POST['description']);
    $date    = $_POST['event_date'];
    $loc     = trim($_POST['location']);
    $seats   = (int)$_POST['max_seats'];
    $image   = trim($_POST['image']);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, location=?, max_seats=?, image=? WHERE event_id=?");
        $stmt->execute([$title, $desc, $date, $loc, $seats, $image, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, location, max_seats, image) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$title, $desc, $date, $loc, $seats, $image]);
    }
    header("Location: events.php");
    exit;
}
/* ---------- fetch ---------- */
$events = $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Events – Heckers Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght=300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" href="../assets/img/Heckers_logo.png">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-hero{text-align:center;padding:40px 20px;background:var(--white);}
    .admin-hero h1{font-size:2em;color:var(--forest);}
    .admin-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:30px;margin:20px auto;max-width:1200px;}
    .admin-table{width:100%;border-collapse:collapse;margin-top:15px;}
    .admin-table th,.admin-table td{padding:10px;border-bottom:1px solid #eee;text-align:left;}
    .admin-table th{background:var(--mint-bg);}
    .btn-small{padding:6px 12px;font-size:.8em;margin-right:4px;}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px;}
    @media(max-width:768px){.form-grid{grid-template-columns:1fr;}}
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
  <h1>Manage Events</h1>
  <a href="?new=1" class="btn">+ Add New Event</a>
</section>

<?php if (isset($_GET['new']) || isset($_GET['edit'])):
      $edit = isset($_GET['edit']) ? $pdo->prepare("SELECT * FROM events WHERE event_id = ?")->execute([(int)$_GET['edit']]) && ($row = $pdo->fetch()) : null; ?>
<section class="admin-card fade-in">
  <h2><?= $edit ? 'Edit Event' : 'Add Event' ?></h2>
  <form method="post" class="form-grid">
    <input type="hidden" name="event_id" value="<?= $edit['event_id'] ?? '' ?>">
    <div>
      <label>Title *</label>
      <input type="text" name="title" value="<?= htmlspecialchars($edit['title'] ?? '') ?>" required>
    </div>
    <div>
      <label>Date & Time *</label>
      <input type="datetime-local" name="event_date" value="<?= str_replace(' ', 'T', $edit['event_date'] ?? '') ?>" required>
    </div>
    <div>
      <label>Location *</label>
      <input type="text" name="location" value="<?= htmlspecialchars($edit['location'] ?? '') ?>" required>
    </div>
    <div>
      <label>Max Seats *</label>
      <input type="number" min="1" name="max_seats" value="<?= $edit['max_seats'] ?? '' ?>" required>
    </div>
    <div style="grid-column:1/-1;">
      <label>Description</label>
      <textarea name="description" rows="4"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
    </div>
    <div style="grid-column:1/-1;">
      <label>Image file name (e.g. workshop.jpg)</label>
      <input type="text" name="image" value="<?= htmlspecialchars($edit['image'] ?? '') ?>">
    </div>
    <div style="grid-column:1/-1;">
      <button type="submit" name="save" class="btn">Save Event</button>
      <a href="events.php" class="btn btn-small" style="margin-left:10px;background:var(--slate);">Cancel</a>
    </div>
  </form>
</section>
<?php endif; ?>

<section class="admin-card fade-in">
  <h2>Upcoming Events</h2>
  <table class="admin-table">
    <thead><tr><th>Title</th><th>Date</th><th>Location</th><th>Seats</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($events as $e): ?>
        <tr>
          <td><?= htmlspecialchars($e['title']) ?></td>
          <td><?= date('d M Y H:i', strtotime($e['event_date'])) ?></td>
          <td><?= htmlspecialchars($e['location']) ?></td>
          <td><?= $e['max_seats'] ?></td>
          <td>
            <a href="?edit=<?= $e['event_id'] ?>" class="btn btn-small">Edit</a>
            <a href="?del=<?= $e['event_id'] ?>" class="btn btn-small remove" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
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