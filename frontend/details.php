<?php
// Auth
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Access Denied</title>
        <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Poppins", sans-serif;
            }
            body {
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                background: radial-gradient(circle at top left, #1a0026, #11001a);
                color: white;
                overflow: hidden;
            }
            .modal {
                background: rgba(42, 0, 56, 0.9);
                border: 1px solid #a81ea8;
                border-radius: 16px;
                padding: 40px 60px;
                text-align: center;
                box-shadow: 0 0 25px rgba(168, 30, 168, 0.5);
                backdrop-filter: blur(15px);
                max-width: 420px;
                animation: fadeIn 0.5s ease;
            }
            .modal img {
                height: 80px;
                margin-bottom: 20px;
                border-radius: 10px;
            }
            .modal h2 {
                color: #ff66cc;
                font-size: 1.6rem;
                margin-bottom: 10px;
            }
            .modal p {
                color: #ddd;
                font-size: 1rem;
                margin-bottom: 30px;
            }
            .modal button {
                background: #25d66f;
                border: none;
                padding: 12px 32px;
                color: white;
                border-radius: 8px;
                font-weight: 600;
                font-size: 1rem;
                cursor: pointer;
                transition: 0.3s;
            }
            .modal button:hover {
                background: #2ecc71;
                transform: scale(1.05);
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body>
        <div class="modal">
            <img src="../frontend/Images/finalLogo_real.png" alt="PetaLink Logo">
            <h2>Access Denied</h2>
            <p>You don\'t have permission to access this page.<br>Please log in as an Customer to continue.</p>
            <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
        </div>
    </body>
    </html>
    ';
    exit();
}
// Database Conenction
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
 include '../backend/DBconnection.php';

$user_id = $_SESSION['user_id'];

// 🔔 Notification count
$stmt = $conn->prepare("SELECT SUM(new_notifs) as total_new FROM (
    SELECT COUNT(*) as new_notifs 
    FROM verification v
    JOIN flowershopowners f ON f.owner_id = v.owner_id
    WHERE v.user_id = ? AND v.status IN ('approved','rejected') AND v.viewed = 0
    UNION ALL
    SELECT COUNT(*) as new_orders
    FROM checkout_history c
    JOIN flowershopowners f ON f.owner_id = c.owner_id
    WHERE c.user_id = ? AND c.status IN ('Completed','Out for Delivery','Confirmed/Preparing') AND c.viewed = 0
) as notif_count");
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$notif_res = $stmt->get_result();
$new_notifs = $notif_res->fetch_assoc()['total_new'] ?? 0;
$stmt->close();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$category = isset($_GET['category']) ? $_GET['category'] : '';

$allowedCategories = ['anniversary', 'birthday', 'valentines', 'sympathy', 'others'];
if (!in_array($category, $allowedCategories)) { die("Invalid category."); }

// 🌸 Fetch flower details
$sql = "SELECT '$category' AS category, a.flowerName, a.price, a.image_path, a.inclusions, f.shop_name, f.owner_id
        FROM $category a
        JOIN flowershopowners f ON a.owner_id = f.owner_id
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  $flowerName = htmlspecialchars($row["flowerName"]);
  $price = number_format($row["price"], 2);
  $rawPrice = $row["price"];
  $imagePath = htmlspecialchars($row["image_path"]);
  $inclusions = htmlspecialchars($row["inclusions"]);
  $shopName = htmlspecialchars($row["shop_name"]);
  $owner_id = $row["owner_id"];
} else {
  $flowerName = "Not found";
  $price = "N/A";
  $rawPrice = 0;
  $imagePath = "";
  $shopName = "";
  $owner_id = 0;
}

// 🌼 Total sold (instead of average)
$sold_sql = "SELECT SUM(quantity) AS total_sold 
             FROM checkout_history 
             WHERE flowerName = ? AND owner_id = ?";
$stmt2 = $conn->prepare($sold_sql);
$stmt2->bind_param("si", $flowerName, $owner_id);
$stmt2->execute();
$sold_result = $stmt2->get_result();
$sold_row = $sold_result->fetch_assoc();
$total_sold = $sold_row['total_sold'] ?? 0;
$stmt2->close();

// 💬 Feedback
$feedback_sql = "
SELECT ch.rating, ch.feedback, u.name, ch.purchase_date
FROM checkout_history ch
JOIN users u ON ch.user_id = u.id
WHERE ch.flowerName = ? AND ch.owner_id = ?
AND ch.feedback IS NOT NULL
ORDER BY ch.purchase_date DESC
";
$stmt3 = $conn->prepare($feedback_sql);
$stmt3->bind_param("si", $flowerName, $owner_id);
$stmt3->execute();
$feedback_result = $stmt3->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($category) ?> Flower Details</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* ---------- Base ---------- */
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
html,body { height:100%; background:#1a0026; color:white; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;}
a { color:inherit; }

/* ---------- Header ---------- */
header {
  position:fixed;
  top:0; left:0; width:100%;
  background:#11001a;
  padding:12px 20px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  border-bottom:2px solid #660066;
  z-index:1200;
  gap:12px;
}
.logo { display:flex; align-items:center; gap:12px; }
.logo img { height:52px; border-radius:8px; }
.logo-text { display:flex; flex-direction:column; line-height:1.1; }
.logo-text span:first-child { font-size:1.4rem; font-weight:700; color:#a81ea8ff; letter-spacing:1px; }
.tagline { font-size:0.75rem; color:#ccc; }

/* ---------- Icons & Search (desktop) ---------- */
.header-right { display:flex; align-items:center; gap:12px; }
.icons { display:flex; align-items:center; gap:12px; }
.icons a { color:white; text-decoration:none; font-size:18px; position:relative; padding:6px; display:inline-flex; align-items:center; justify-content:center; }
.search-bar { display:flex; align-items:center; height:38px; background:#11001a; border-radius:8px; overflow:hidden; border:1px solid #2a0038; }
.search-bar input { flex:1; padding:6px 10px; border:none; outline:none; background:white; color:black; font-size:0.9rem; }
.search-bar button { display:flex; align-items:center; justify-content:center; padding:10px 12px; border:none; background:#660066; color:white; cursor:pointer; }

/* ---------- Category navbar (desktop) ---------- */
.navbar {
  position:fixed;
  top:76px;
  left:0;
  width:100%;
  display:flex;
  justify-content:center;
  gap: 10px;
  background:#f3e9ff;
  padding: 6px 0;
  z-index:1100;
}
.navbar a { margin:0 12px; text-decoration:none; color:#5b2c6f; font-weight:600; font-size:14px; padding:6px 10px; border-radius:6px; }
.navbar a.active, .navbar a[aria-current="page"] { border-bottom:3px solid #5b2c6f; }
.navbar a:hover { color:#a81ea8ff; }

.inclusions-box{
  background:#2a0038;border:1px solid #660066;border-radius:12px;padding:10px; color:white;
  /* height:200px; */
}

.inclusion-text {
    margin-bottom: 10px;
    /* text-align: center; */
}


ul{
  margin-left: 20px;
}

.feedback{
background:#2a0038;border:1px solid #660066;border-radius:12px;padding:10px; color:white;
}
.feedback-text{
  margin-top: 20px;
  margin-bottom:10px;
  /* text-align: center; */
}
/* Scrollable Inclusions & Feedback */
.inclusions-box, 
.feedback {
    max-height: 230px;
    overflow-y: auto;
}

/* Pagination */
.pagination {
    margin-top: 12px;
    text-align: center;
}

.pagination a {
    padding: 6px 12px;
    margin: 2px;
    background: #660066;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    border: 1px solid #a81ea8;
}

.pagination a.active {
    background: #a81ea8;
}

.pagination a:hover {
    background: #8b008b;
}


/* ---------- Banner ---------- */
.picFlower { background-image:url("./Images/finalLogo_real.png"); background-position:center; width:100%; height:310px; position:relative; display:flex; align-items:center; justify-content:center; margin-top:120px; }
.picFlower::after { content:""; position:absolute; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.4); }
.picOverlay { position:relative; text-align:center; color:white; z-index:1; }

/* ---------- Back button ---------- */
.back-btn { margin:16px 20px; background:rgba(102,0,102,0.7); width:75px; padding:6px; font-weight:bold; border-radius:20px; display:inline-block; }
.back-btn a { text-decoration:none; color:white; font-size:15px; display:flex; align-items:center; gap:8px; }
main{max-width:1100px;margin:20px auto;padding:20px;display:flex;flex-direction:column;gap:30px;}
.details-wrapper{display:flex;flex-wrap:wrap;gap:30px;justify-content:center;}
.left-panel,.right-panel{background:#2a0038;border:1px solid #660066;border-radius:12px;padding:20px;color:white;}
.left-panel{width:350px;text-align:center;}
.left-panel img{width:100%;height:220px;object-fit:cover;border-radius:12px;margin-bottom:15px;}
.right-panel{flex:1;max-height:600px;overflow-y:auto;}
.feedback-box{margin-bottom:15px;padding:10px;background:rgba(255,255,255,0.1);border-radius:10px;}
.feedback-box strong{color:white;}
.quantity-wrapper{display:flex;justify-content:center;align-items:center;gap:10px;margin:20px 0;}
input[type="number"]{width:60px;padding:8px;border-radius:8px;border:1px solid #660066;background:#fff;color:#000;text-align:center;}
button{padding:10px;border:none;border-radius:25px;background:#660066;color:#fff;cursor:pointer;transition:.3s;}

/* ---------- Mobile burger ---------- */
.burger{display:none;font-size:26px;background:transparent;border:none;color:white;cursor:pointer;padding:6px 10px;}
.mobile-menu{display:none;position:fixed;top:64px;right:12px;left:12px;background:linear-gradient(180deg, rgba(17,0,26,0.98), rgba(26,0,38,0.98));border:1px solid rgba(102,0,102,0.6);border-radius:12px;padding:12px;z-index:1300;box-shadow:0 10px 40px rgba(0,0,0,0.6);}
.mobile-menu .icons{display:flex;justify-content:space-around;margin-bottom:10px;}
.mobile-menu .navbar{position:static;background:transparent;display:flex;flex-direction:column;gap:8px;padding:0;}
.mobile-menu .navbar a{color:#fff;background:transparent;padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);}

/* Responsive rules */
@media (max-width: 820px){
  .left-panel{width:100%;}
  .right-panel{width:100%;max-height:none;}
  .burger{display:inline-flex;}
  .header-right{display:none;}
  .navbar{display:none;}
  main{margin-top:10px;padding:16px;}
  .picFlower{height:250px;margin-top:80px;}
}
@media (max-width: 420px){
  .picFlower{height:180px;margin-top:110px;}
  .logo img{height:42px;}
}
</style>
</head>
<body>
<header>
  <div class="logo">
    <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>

  <div class="header-right">
    <div class="icons">
      <a href="notification.php" id="notifBell" title="Notification" style="position:relative;">
        <i class="fas fa-bell"></i>
        <span id="notifCount" style="position:absolute;top:-6px;right:-6px;background:red;color:white;font-size:0.7rem;padding:2px 6px;border-radius:50%;font-weight:bold;"><?= $new_notifs ?></span>
      </a>
      <a href="profile.php" title="Profile"><i class="fas fa-user"></i></a>
      <a href="purchaseList.php" title="Cart"><i class="fas fa-cart-shopping"></i></a>
      <a href="checkoutPending.php" title="Orders"><i class="fa-solid fa-shopping-bag"></i></a>
    </div>
  </div>

  <button class="burger" id="burgerBtn" aria-label="Open menu">≡</button>
</header>

<div class="navbar">
  <a href="anniversary.php">Anniversary</a>
  <a href="birthday.php">Birthday</a>
  <a href="valentines.php">Valentines</a>
  <a href="sympathy.php">Sympathy</a>
  <a href="others.php">Others</a>
</div>

<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
  <div class="icons">
    <a href="notification.php" id="notifBellMobile" title="Notification" style="position:relative;">
      <i class="fas fa-bell"></i>
      <span id="notifCountMobile" style="position:absolute;top:-6px;right:-6px;background:red;color:white;font-size:0.7rem;padding:2px 6px;border-radius:50%;font-weight:bold;"><?= $new_notifs ?></span>
    </a>
    <a href="profile.php" title="Profile"><i class="fas fa-user"></i></a>
    <a href="purchaseList.php" title="Cart"><i class="fas fa-cart-shopping"></i></a>
    <a href="checkoutPending.php" title="Orders"><i class="fa-solid fa-shopping-bag"></i></a>
  </div>
  <nav class="navbar">
    <a href="anniversary.php">Anniversary</a>
    <a href="birthday.php">Birthday</a>
    <a href="valentines.php">Vsalentines</a>
    <a href="sympathy.php">Sympathy</a>
    <a href="others.php">Others</a>
  </nav>
</div>

<div class="picFlower">
   <div class="picOverlay">
    <h1>Bloom with Every Occasion</h1>
    <p>Elegant flowers, perfect for your moments</p>
  </div>
</div>

<div class="back-btn">
  <a href="anniversary.php"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<main>
  <div class="details-wrapper">
    <div class="left-panel">
      <?php if ($imagePath): ?>
        <img src="<?= $imagePath ?>" alt="<?= $flowerName ?>">
      <?php endif; ?>
      <h2><?= $flowerName ?></h2>
      <p style="font-size:18px; color:#28a745; font-weight:bold;">₱<?= $price ?></p>
      <p>by <a href="shopLocation.php?owner_id=<?= $owner_id ?>" style="color:#ff66cc;"><?= $shopName ?></a></p>
      <p style="color:#ccc;">( Sold <?= $total_sold ?> )</p>

      <form action="purchase.php" method="POST">
        <input type="hidden" name="flowerName" value="<?= $flowerName ?>">
        <input type="hidden" name="price" value="<?= $rawPrice ?>">
        <input type="hidden" name="owner_id" value="<?= $owner_id ?>">
        <div class="quantity-wrapper">
          <button type="button" onclick="adjustQty(-1)">-</button>
          <input type="number" id="quantity" name="quantity" value="1" min="1">
          <button type="button" onclick="adjustQty(1)">+</button>
        </div>
        <button type="submit">Add to Cart</button>
      </form>
      
    </div>

    <div class="right-panel">
<!-- /////////////////////////////////////////////////////// -->
<?php 
$inclusionsList = array_map('trim', explode(",", $inclusions));
$totalInclusions = count($inclusionsList);
$incLimit = 5;
$incPage = isset($_GET['inc_page']) ? intval($_GET['inc_page']) : 1;
$incStart = ($incPage - 1) * $incLimit;
$inclusionsToShow = array_slice($inclusionsList, $incStart, $incLimit);
?>

<h3 class="inclusion-text">Inclusions</h3>
<div class="inclusions-box">
    <ul>
        <?php foreach ($inclusionsToShow as $inc): ?>
            <li><?= htmlspecialchars($inc) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
 <!-- Pagination -->
    <div class="pagination">
        <?php 
        $incTotalPages = ceil($totalInclusions / $incLimit);

        for ($i = 1; $i <= $incTotalPages; $i++): 
            $active = ($i == $incPage) ? 'active' : '';
        ?>
            <a class="<?= $active ?>" 
               href="?id=<?= $id ?>&category=<?= $category ?>&inc_page=<?= $i ?>#inclusionsBox">
               <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<!-- /////////////////////////////////////////////////////// -->
<?php
$feedbackArray = [];
while ($fb = $feedback_result->fetch_assoc()) { $feedbackArray[] = $fb; }

$totalFeedback = count($feedbackArray);
$fbLimit = 8;
$fbPage = isset($_GET['fb_page']) ? intval($_GET['fb_page']) : 1;
$fbStart = ($fbPage - 1) * $fbLimit;
$feedbackToShow = array_slice($feedbackArray, $fbStart, $fbLimit);
?>

  <h3 class="feedback-text">Customers Feedback</h3>
<div class="feedback" id="feedbackSection">

    <?php if (count($feedbackToShow) === 0): ?>
        <p style="color:#ccc;">No feedback yet.</p>
    <?php endif; ?>

    <?php foreach ($feedbackToShow as $fb): ?>
      <div class="feedback-box">
            <strong><?= htmlspecialchars($fb['name']) ?></strong> ⭐ <?= $fb['rating'] ?>/5
            <p><?= htmlspecialchars($fb['feedback']) ?></p>
            <small><?= $fb['purchase_date'] ?></small>
          </div>
    <?php endforeach; ?>
</div>
 <!-- Pagination -->
    <div class="pagination">
        <?php 
        $fbTotalPages = ceil($totalFeedback / $fbLimit);

        for ($i = 1; $i <= $fbTotalPages; $i++): 
            $active = ($i == $fbPage) ? 'active' : '';
        ?>
            <a class="<?= $active ?>" 
               href="?id=<?= $id ?>&category=<?= $category ?>&fb_page=<?= $i ?>#feedbackSection">
               <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

    </div>
  </div>
</main>

<script>
function adjustQty(change){
  const qty=document.getElementById('quantity');
  qty.value=Math.max(1,parseInt(qty.value)+change);
}

// Burger toggle
const burgerBtn = document.getElementById('burgerBtn');
const mobileMenu = document.getElementById('mobileMenu');
let mobileOpen = false;
if (burgerBtn) {
  burgerBtn.addEventListener('click', () => {
    mobileOpen = !mobileOpen;
    mobileMenu.style.display = mobileOpen ? 'block' : 'none';
    mobileMenu.setAttribute('aria-hidden', mobileOpen ? 'false' : 'true');
    if (mobileOpen) mobileMenu.scrollIntoView({behavior:'smooth',block:'start'});
  });
  document.addEventListener('click', (e)=>{
    if(!mobileOpen) return;
    if(!mobileMenu.contains(e.target) && e.target!==burgerBtn){
      mobileOpen=false;
      mobileMenu.style.display='none';
      mobileMenu.setAttribute('aria-hidden','true');
    }
  });
}

// Notifications
const notifBell = document.getElementById('notifBell');
const notifBellMobile = document.getElementById('notifBellMobile');
function handleNotifClick(e){
  e.preventDefault();
  document.getElementById('notifCount').textContent='0';
  document.getElementById('notifCountMobile').textContent='0';
  fetch('notification.php',{method:'POST'})
    .then(()=>window.location.href='notification.php')
    .catch(err=>console.error(err));
}
if(notifBell) notifBell.addEventListener('click',handleNotifClick);
if(notifBellMobile) notifBellMobile.addEventListener('click',handleNotifClick);
</script>
<script src="JS/notificationBell.js"></script>
</body>
</html>