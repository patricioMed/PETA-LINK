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
            * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
            body { height:100vh; display:flex; justify-content:center; align-items:center; background:radial-gradient(circle at top left, #1a0026, #11001a); color:white; overflow:hidden; }
            .modal { background:rgba(42,0,56,0.9); border:1px solid #a81ea8; border-radius:16px; padding:40px 60px; text-align:center; box-shadow:0 0 25px rgba(168,30,168,0.5); backdrop-filter:blur(15px); max-width:420px; animation:fadeIn 0.5s ease; }
            .modal img { height:80px; margin-bottom:20px; border-radius:10px; }
            .modal h2 { color:#ff66cc; font-size:1.6rem; margin-bottom:10px; }
            .modal p { color:#ddd; font-size:1rem; margin-bottom:30px; }
            .modal button { background:#25d66f; border:none; padding:12px 32px; color:white; border-radius:8px; font-weight:600; font-size:1rem; cursor:pointer; transition:0.3s; }
            .modal button:hover { background:#2ecc71; transform:scale(1.05); }
            @keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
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

if (!isset($_GET['owner_id'])) {
    die("No shop selected.");
}

$owner_id = intval($_GET['owner_id']);
$user_id = $_SESSION['user_id'];

//Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
include '../backend/DBconnection.php';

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
$new_notifs = ($notif_res && $notif_res->num_rows > 0) ? $notif_res->fetch_assoc()['total_new'] : 0;
$stmt->close();

// 🏪 Get shop name
$stmtShop = $conn->prepare("SELECT shop_name FROM flowershopowners WHERE owner_id = ?");
$stmtShop->bind_param("i", $owner_id);
$stmtShop->execute();
$shopResult = $stmtShop->get_result();
if ($shopResult->num_rows === 0) die("Shop not found.");
$shopName = htmlspecialchars($shopResult->fetch_assoc()['shop_name']);
$stmtShop->close();

// 🔹 Pagination settings
$limit = 12; // flowers per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// 🔹 Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$search_sql = "";
$params = [$owner_id];
$types = "i";
if (!empty($search)) {
    $search_sql = " AND a.flowerName LIKE ?";
    $types .= "s";
    $params[] = "%$search%";
}

// 🔹 Total rows for pagination
$count_sql = "SELECT COUNT(*) as total FROM anniversary a WHERE a.owner_id = ? $search_sql";
$stmtCount = $conn->prepare($count_sql);
$stmtCount->bind_param($types, ...$params);
$stmtCount->execute();
$total_res = $stmtCount->get_result();
$total_rows = $total_res->fetch_assoc()['total'] ?? 0;
$total_pages = ceil($total_rows / $limit);
$stmtCount->close();

// 🔹 Flowers query with limit and offset
$sql = "SELECT a.id, a.flowerName, a.price, a.image_path, a.availability
        FROM anniversary a
        WHERE a.owner_id = ? $search_sql
        ORDER BY a.flowerName ASC
        LIMIT ? OFFSET ?";
$types .= "ii";
$params[] = $limit;
$params[] = $offset;

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= $shopName ?> - Anniversary Flowers</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="css/flowerCategory.css">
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

/* ---------- Banner ---------- */
.picFlower { background-image:url("./Images/finalLogo_real.png"); background-position:center; width:100%; height:310px; position:relative; display:flex; align-items:center; justify-content:center; margin-top:120px; }
.picFlower::after { content:""; position:absolute; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.4); }
.picOverlay { position:relative; text-align:center; color:white; z-index:1; }

/* ---------- Back button ---------- */
.back-btn { margin:16px 20px; background:rgba(102,0,102,0.7); width:75px; padding:6px; font-weight:bold; border-radius:20px; display:inline-block; }
.back-btn a { text-decoration:none; color:white; font-size:15px; display:flex; align-items:center; gap:8px; }

/* ---------- Main & grid ---------- */
main { max-width:1100px; margin:30px auto; padding:20px; display:flex; flex-direction:column; gap:30px; }
.product-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
.product-card { background:#2a0038; border:1px solid #660066; border-radius:12px; padding:18px; text-align:center; transition:transform 0.2s; }
.product-card:hover { transform:translateY(-5px); box-shadow:0 8px 25px rgba(0,0,0,0.15); }
.product-card img { width:100%; height:180px; object-fit:cover; border-radius:10px; margin-bottom:12px; }
.product-info h3 { font-size:1.1rem; color:#ff66cc; margin-bottom:8px; font-weight:600; }
.product-info .shop-name a { color:#ff66cc; text-decoration:none; font-weight:600; }
.product-info .price { font-size:1rem; font-weight:bold; color:#FFBF00; margin-bottom:6px; }
.product-info .sold { color:#fff; font-weight:500; margin-top:6px; }
.view-button { background:#660066; color:white; padding:8px 20px; border:none; border-radius:25px; text-decoration:none; font-size:0.95rem; display:inline-block; margin-top:10px; }
.view-button:hover { background:#ff66cc; transform:scale(1.03); }

/* ---------- Pagination ---------- */
.pagination { text-align:center; margin-top:10px; display:flex; justify-content:center; gap:8px; flex-wrap:wrap; margin-bottom:20px; }
.pagination a { margin:0 5px; padding:8px 12px; background:#2a0038; color:white; border:1px solid #660066; border-radius:6px; text-decoration:none; display:inline-block; }
.pagination a.active { background:#ff66cc; border-color:#660066; color:#000; }

/* ---------- Mobile (burger) ---------- */
.burger {
  display:none;
  font-size:26px;
  background:transparent;
  border:none;
  color:white;
  cursor:pointer;
  padding:6px 10px;
}
.mobile-menu {
  display:none;
  position:fixed;
  top:64px;
  right:12px;
  left:12px;
  background:linear-gradient(180deg, rgba(17,0,26,0.98), rgba(26,0,38,0.98));
  border:1px solid rgba(102,0,102,0.6);
  border-radius:12px;
  padding:12px;
  z-index:1300;
  box-shadow:0 10px 40px rgba(0,0,0,0.6);
}
/* Mobile menu sections */
.mobile-menu .search-bar { margin-bottom:10px; }
.mobile-menu .icons { display:flex; justify-content:space-around; margin-bottom:10px; }
.mobile-menu .navbar { position:static; background:transparent; display:flex; flex-direction:column; gap:8px; padding:0; }
.mobile-menu .navbar a { color:#fff; background:transparent; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.04); }
/* Hide category on desktop */
.mobile-category { display: none; font-size: 1.9rem; font-weight:bold; color:white; text-align: center; }

/* Show on mobile only */
@media (max-width: 680px) {
  .mobile-category { display: block; }
}
/* ---------- Responsive rules ---------- */
@media (max-width: 1100px) {
  .product-grid { grid-template-columns:repeat(3,1fr); }
}
@media (max-width: 820px) {
  .product-grid { grid-template-columns:repeat(2,1fr); }
  .logo img { height:48px; }
  .logo-text span:first-child { font-size:1.2rem; }
}
@media (max-width: 680px) {
  /* Hide desktop header sections, show burger */
  .header-right { display:none; }
  .navbar { display:none; }
  .burger { display:inline-flex; align-items:center; justify-content:center; }
  .product-grid { grid-template-columns:repeat(2,1fr); }
  main { padding:16px; margin-top:20px; }
  .picFlower { height:220px; margin-top:120px; }
}
@media (max-width: 420px) {
  .product-grid { grid-template-columns:repeat(1,1fr); }
  .logo img { height:42px; }
  .picFlower { height:180px; margin-top:110px; }
}
</style>
</head>
<body>

<header>
  <div style="display:flex; align-items:center; gap:10px;">
    <div class="logo">
      <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
      <div class="logo-text">
        <span>PETALINK</span>
        <span class="tagline">Powered by petals, driven by links</span>
      </div>
    </div>
  </div>

  <div class="header-right">
    <!-- Desktop search + icons -->
      <form method="GET" action="anniversarySpecificowner.php" class="search-bar">
      <input type="hidden" name="owner_id" value="<?= $owner_id ?>">
      <input type="text" name="search" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>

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

  <!-- Burger button (Option 2 style: thicker lines) -->
  <button class="burger" id="burgerBtn" aria-label="Open menu" title="Menu">≡</button>
</header>

<!-- Category navbar (desktop) -->
<div class="navbar" role="navigation" aria-label="Categories">
  <a style="border-bottom: 3px solid #5b2c6f; text-decoration: none;" href="anniversarySpecificowner.php?owner_id=<?= $owner_id ?>">Anniversary</a>
  <a href="birthdaySpecificowner.php?owner_id=<?= $owner_id ?>">Birthday</a>
  <a href="valentinesSpecificowner.php?owner_id=<?= $owner_id ?>">Valentines</a>
  <a href="sympathySpecificowner.php?owner_id=<?= $owner_id ?>">Sympathy</a>
  <a href="othersSpecificowner.php?owner_id=<?= $owner_id ?>">Others</a>
</div>

<!-- Mobile menu (hidden by default) -->
<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
  <!-- Search -->
  <form method="GET" action="anniversarySpecificowner.php" class="search-bar">
      <input type="hidden" name="owner_id" value="<?= $owner_id ?>">
      <input type="text" name="search" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>

  <!-- Icons -->
  <div class="icons" style="margin-bottom:8px;">
    <a href="notification.php" id="notifBellMobile" title="Notification" style="position:relative;">
      <i class="fas fa-bell"></i>
      <span id="notifCountMobile" style="position:absolute;top:-6px;right:-6px;background:red;color:white;font-size:0.7rem;padding:2px 6px;border-radius:50%;font-weight:bold;"><?= $new_notifs ?></span>
    </a>
    <a href="profile.php" title="Profile"><i class="fas fa-user"></i></a>
    <a href="purchaseList.php" title="Cart"><i class="fas fa-cart-shopping"></i></a>
    <a href="checkoutPending.php" title="Orders"><i class="fa-solid fa-shopping-bag"></i></a>
  </div>

  <!-- Category links -->
  <nav class="navbar" aria-label="Mobile categories">
<a style="border-bottom: 3px solid #5b2c6f; text-decoration: none;" href="anniversarySpecificowner.php?owner_id=<?= $owner_id ?>">Anniversary</a>
  <a href="birthdaySpecificowner.php?owner_id=<?= $owner_id ?>">birthday</a>
  <a href="valentinesSpecificowner.php?owner_id=<?= $owner_id ?>">valentines</a>
  <a href="sympathySpecificowner.php?owner_id=<?= $owner_id ?>">sympathy</a>
  <a href="othersSpecificowner.php?owner_id=<?= $owner_id ?>">others</a>
  </nav>
</div>

<div class="picFlower">
  <div class="picOverlay">
    <h1><?= $shopName ?> - Anniversary Collection</h1>
    <p>Elegant flowers, perfect for your moments</p>
  </div>
</div>

<div class="back-btn"><a href="home.php"><i class="fas fa-arrow-left"></i> Back</a></div>

<main>
  <div class="product-grid">
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $id = $row["id"];
            $flowerName = htmlspecialchars($row["flowerName"]);
            $price = number_format($row["price"], 2);
            $imagePath = htmlspecialchars($row["image_path"]);

            // 🌸 Total sold pieces
            $sold_sql = "SELECT SUM(quantity) as total_sold FROM checkout_history WHERE flowerName=? AND owner_id=?";
            $sold_stmt = $conn->prepare($sold_sql);
            $sold_stmt->bind_param("si", $row["flowerName"], $owner_id);
            $sold_stmt->execute();
            $sold_res = $sold_stmt->get_result();
            $sold_data = $sold_res->fetch_assoc();
            $totalSold = $sold_data['total_sold'] ? intval($sold_data['total_sold']) : 0;
            $sold_stmt->close();

            $availabilityText = ($row['availability'] == 1)
                ? "<span style='color:#28a745;'>Available</span>"
                : "<span style='color:#ff4d4d;'>Unavailable</span>";

echo '
<div class="product-card">
  <a href="'.($row['availability'] == 1 ? 'details.php?id='.$id.'&category=anniversary' : '#').'" 
     '.($row['availability'] == 0 ? 'style="pointer-events:none;cursor:not-allowed;"' : '').'>
    <img src="'.$imagePath.'" alt="'.$flowerName.'" 
         '.($row['availability'] == 0 ? 'style="opacity:0.6;filter:grayscale(60%);"' : '').'>
  </a>
  <div class="product-info">
    <h3>'.$flowerName.'</h3>
    <div class="shop-name">by <a href="shopLocation.php?owner_id='.$owner_id.'">'.$shopName.'</a></div>
    <div class="price">₱ '.$price.'</div>
    <div style="color:#fff; font-weight:500; margin-top:5px;">( Sold '.$totalSold.' )</div>
    <div style="margin-bottom: 15px;" class="availability">'.$availabilityText.'</div>
    <a class="view-button" 
       href="'.($row['availability'] == 1 ? 'details.php?id='.$id.'&category=anniversary' : '#').'" 
       '.($row['availability'] == 0 ? 'style="pointer-events:none;opacity:0.5;cursor:not-allowed;"' : '').'>
       View Details
    </a>
  </div>
</div>';
        }
    } else {
        echo "<p style='padding:20px; text-align:center; color:#ccc;'>No flowers found in this shop.</p>";
    }
    $stmt->close();
    $conn->close();
    ?>
  </div>

  <!-- Pagination -->
  <?php if ($total_pages > 1): ?>
  <div class="pagination">
    <?php if ($page > 1): ?>
      <a href="?owner_id=<?= $owner_id ?>&page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">Prev</a>
    <?php endif; ?>
    <?php for($i=1; $i<=$total_pages; $i++): ?>
      <a href="?owner_id=<?= $owner_id ?>&page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $total_pages): ?>
      <a href="?owner_id=<?= $owner_id ?>&page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">Next</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</main>

<script src="JS/notificationBell.js"></script>
<script>
// Burger toggle
const burgerBtn = document.getElementById('burgerBtn');
const mobileMenu = document.getElementById('mobileMenu');
let mobileOpen = false;

if (burgerBtn) {
  burgerBtn.addEventListener('click', () => {
    mobileOpen = !mobileOpen;
    mobileMenu.style.display = mobileOpen ? 'block' : 'none';
    mobileMenu.setAttribute('aria-hidden', mobileOpen ? 'false' : 'true');
    // scroll into view on open (mobile)
    if (mobileOpen) mobileMenu.scrollIntoView({behavior: 'smooth', block: 'start'});
  });
  // close when clicking outside
  document.addEventListener('click', (e) => {
    if (!mobileOpen) return;
    const target = e.target;
    if (!mobileMenu.contains(target) && target !== burgerBtn) {
      mobileOpen = false;
      mobileMenu.style.display = 'none';
      mobileMenu.setAttribute('aria-hidden', 'true');
    }
  });
}

// Notification click behavior for both desktop & mobile
const notifBell = document.getElementById('notifBell');
const notifBellMobile = document.getElementById('notifBellMobile');
function handleNotifClick(e) {
  e.preventDefault();
  const notifCount = document.getElementById('notifCount');
  const notifCountMobileEl = document.getElementById('notifCountMobile');
  if (notifCount) notifCount.textContent = '0';
  if (notifCountMobileEl) notifCountMobileEl.textContent = '0';
  fetch('notification.php', { method: 'POST' })
    .then(() => window.location.href = 'notification.php')
    .catch(err => console.error(err));
}
if (notifBell) notifBell.addEventListener('click', handleNotifClick);
if (notifBellMobile) notifBellMobile.addEventListener('click', handleNotifClick);
</script>
</body>
</html>
