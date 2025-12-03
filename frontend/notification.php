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
$user_id = $_SESSION['user_id'];

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
include '../backend/DBconnection.php';

// 🔹 Pagination settings (LIMIT 10 ONLY)
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// 🔹 Total rows for pagination (combined notifications)
$count_sql = "
    SELECT COUNT(*) AS total FROM (
        SELECT v.id
        FROM verification v
        JOIN flowershopowners f ON f.owner_id = v.owner_id
        WHERE v.user_id = ? AND v.status IN ('approved','rejected')
        UNION ALL
        SELECT c.id
        FROM checkout_history c
        JOIN flowershopowners f ON f.owner_id = c.owner_id
        WHERE c.user_id = ? AND c.status IN ('Completed','Out for Delivery','Confirmed/Preparing')
    ) AS all_notifs
";

$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ii", $user_id, $user_id);
$count_stmt->execute();
$total_res = $count_stmt->get_result();
$total_rows = $total_res->fetch_assoc()['total'] ?? 0;
$total_pages = ceil($total_rows / $limit);
$count_stmt->close();

// 🔹 Main query with LIMIT + OFFSET
$sql_verif = "
    SELECT 'verification' AS type, v.id, v.status, f.shop_name, v.submitted_at
    FROM verification v
    JOIN flowershopowners f ON f.owner_id = v.owner_id
    WHERE v.user_id = ? AND v.status IN ('approved','rejected')
";

$sql_orders = "
    SELECT 'order' AS type, c.id, c.status, f.shop_name, c.purchase_date AS submitted_at
    FROM checkout_history c
    JOIN flowershopowners f ON f.owner_id = c.owner_id
    WHERE c.user_id = ? AND c.status IN ('Completed','Out for Delivery','Confirmed/Preparing')
";

$sql = "$sql_verif UNION ALL $sql_orders 
        ORDER BY submitted_at DESC 
        LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

$notif_sql = "
    SELECT COUNT(*) as new_notifs 
    FROM verification v
    JOIN flowershopowners f ON f.owner_id = v.owner_id
    WHERE v.user_id = ? AND v.status IN ('approved','rejected') AND v.viewed = 0
    UNION ALL
    SELECT COUNT(*) as new_orders
    FROM checkout_history c
    JOIN flowershopowners f ON f.owner_id = c.owner_id
    WHERE c.user_id = ? AND c.status IN ('Completed','Out for Delivery','Confirmed/Preparing') AND c.viewed = 0

";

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
$new_notifs = 0;
if ($notif_res && $notif_res->num_rows > 0) {
    $row = $notif_res->fetch_assoc();
    $new_notifs = $row['total_new'];
}
$stmt->close();

// Verification notifications (for customer)
$sql_verif = "
    SELECT 'verification' as type, v.id, v.status, f.shop_name, v.submitted_at
    FROM verification v
    JOIN flowershopowners f ON f.owner_id = v.owner_id
    WHERE v.user_id = ? AND v.status IN ('approved','rejected')
";

// Completed/Delivered orders (for customer)
$sql_orders = "
    SELECT 'order' as type, c.id, c.status, f.shop_name, c.purchase_date as submitted_at
    FROM checkout_history c
    JOIN flowershopowners f ON f.owner_id = c.owner_id
    WHERE c.user_id = ? AND c.status IN ('Completed','Out for Delivery','Confirmed/Preparing')
";

// $sql = "$sql_verif UNION ALL $sql_orders ORDER BY submitted_at DESC";
$sql = "$sql_verif UNION ALL $sql_orders ORDER BY submitted_at DESC LIMIT $limit OFFSET $offset";


$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Mark verification notifications as viewed
$update_verif_sql = "UPDATE verification SET viewed = 1 WHERE user_id = ?";
$update_verif_stmt = $conn->prepare($update_verif_sql);
$update_verif_stmt->bind_param("i", $user_id);
$update_verif_stmt->execute();
$update_verif_stmt->close();

// Mark orders as viewed for customer
$update_order_sql = "UPDATE checkout_history SET viewed = 1 WHERE user_id = ? AND status IN ('Completed','Out for Delivery', 'Confirmed/Preparing')";
$update_order_stmt = $conn->prepare($update_order_sql);
$update_order_stmt->bind_param("i", $user_id);
$update_order_stmt->execute();
$update_order_stmt->close();
?>


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>PetaLink - Notifications</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
body { background:#1a0026; color:white; min-height:100vh; }

/* Header */
header {
  position: fixed; top: 0; left: 0;
  width: 100%; background: #11001a;
  padding: 12px 30px; display: flex;
  align-items: center; justify-content: space-between;
  border-bottom: 2px solid #660066; flex-wrap: wrap;
  z-index: 1000;
}
.logo { display:flex; align-items:center; gap:12px; }
.logo img { height:55px; border-radius:8px; }
.logo-text { display:flex; flex-direction:column; line-height:1.2; }
.logo-text span:first-child { font-size:1.6rem; font-weight:700; color:#a81ea8ff; letter-spacing:1px; }
.tagline { font-size:0.8rem; font-weight:400; color:#ccc; letter-spacing:0.5px; margin-top:2px; }

/* Icons */
.icons { display:flex; align-items:center; gap:23px; margin-bottom: 5px;}
.icons a, .icons i { color:white; text-decoration:none; font-size:18px; transition:color 0.3s; }
.icons a:hover, .icons i:hover { color:white; }

.navbar {
  position: fixed;       /* Make it fixed */
  top: 80px;         /* Below the header (header height ~80px) */
  left: 0;
  width: 100%;
  display: flex;
  justify-content: center;
  background: #f3e9ff;
  padding: 10px 0;
  z-index: 999;          /* Above main content */
}

.navbar a {
  margin:0 15px;
  text-decoration:none;
  color:#5b2c6f;
  font-weight:600;
  font-size:14px;
  position: relative;
}
.navbar a:hover { color:#a81ea8ff; }
.navbar a::after {
  content:"";
  position:absolute;
  left:0; bottom:-3px;
  width:0;
  height:2px;
  background-color:#a81ea8ff;
  transition:width 0.3s;
}
.navbar a:hover::after { width:100%; }

/* Banner */
.picFlower {
  background-image: url("./Images/finalLogo_real.png");
  background-position: center;
  width: 100%;
  height: 310px;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-top: 95px;
}
.picFlower::after {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.4);
}
.picOverlay { position: relative; text-align:center; color:white; z-index:1; }
.picOverlay h1 { font-size: 2.2rem; margin-bottom:10px; font-weight:600; }
.picOverlay p { font-size:1rem; }

/* Back button */
.back-btn { margin:20px 30px 10px 30px;
  background: rgba(102,0,102,0.7);
  width: 75px;
  padding: 5px;
   font-weight:bold;
  border-radius: 20px;
 }
.back-btn a {
  text-decoration:none;
  color:white;
  font-size:16px;
  display:flex;
  align-items:center;
}
.back-btn a i { margin-right:6px; }

/* Main content */
main { max-width:1100px; margin:10px auto 30px auto; padding:20px; display:flex; flex-direction:column; gap:20px; background-color: #fff; border-radius:12px; }

/* Notification cards */
.notification { background:#2a0038; padding:20px; border-radius:12px; border:1px solid #660066; box-shadow:0 4px 12px rgba(0,0,0,0.2); color:white; }
.approved { border-left:5px solid #28a745; }
.rejected { border-left:5px solid #dc3545; }
.completed, .delivered { border-left:5px solid #007bff; }
.notification small { display:block; margin-top:5px; color:#ccc; }

.navbar {position:fixed;top:76px;left:0;width:100%;display:flex;justify-content:center;gap: 10px;background:#f3e9ff;padding: 6px 0;z-index:1100;}
.navbar a {margin:0 12px;text-decoration:none;color:#5b2c6f;font-weight:600;font-size:14px;padding:6px 10px;border-radius:6px;}
.navbar a:hover {color:#a81ea8ff;}

.pagination {
    text-align:center;
    margin-top:10px;
    display:flex;
    justify-content:center;
    gap:8px;
    flex-wrap:wrap;
    margin-bottom:20px;
}
.pagination a {
    margin:0 5px;
    padding:8px 12px;
    background:#2a0038;
    color:white;
    border:1px solid #660066;
    border-radius:6px;
    text-decoration:none;
}
.pagination a.active {
    background:#ff66cc;
    border-color:#660066;
    color:#000;
}

/* Responsive */
@media (max-width:768px) { main { margin:120px 20px 20px 20px; padding:15px; } }
.burger {display:none;font-size:26px;background:transparent;border:none;color:white;cursor:pointer;padding:6px 10px;}
.mobile-menu {display:none;position:fixed;top:64px;right:12px;left:12px;background:linear-gradient(180deg, rgba(17,0,26,0.98), rgba(26,0,38,0.98));border:1px solid rgba(102,0,102,0.6);border-radius:12px;padding:12px;z-index:1300;box-shadow:0 10px 40px rgba(0,0,0,0.6);}
.mobile-menu .search-bar { margin-bottom:10px; }
.mobile-menu .icons { display:flex; justify-content:space-around; margin-bottom:10px; }
.mobile-menu .navbar { position:static; background:transparent; display:flex; flex-direction:column; gap:8px; padding:0; }
.mobile-menu .navbar a { color:#fff; background:transparent; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.04); }
/* Responsive burger menu */
@media(max-width:680px){
  .icons{display:none;}
  .navbar{display:none;}
  .burger{display:inline-flex;}
  .picFlower{margin-top:140px;}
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

  <!-- Desktop search and icons -->
  <div class="icons">
    <!-- <form method="GET" action="checkoutToCompleted.php" class="search-bar">
      <input type="text" name="search" placeholder="Search orders..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form> -->
    <a href="notification.php" id="notifBell" title="Notification" style="position:relative;">
      <i class="fas fa-bell"></i>
      <span id="notifCount" style="
        position:absolute;
        top:-12px;
        right:-11px;
        background:red;
        color:white;
        font-size:0.7rem;
        padding:2px 6px;
        border-radius:50%;
        font-weight:bold;
      "><?= $new_notifs ?></span>
    </a>
    <a href="profile.php" title="Profile"><i class="fas fa-user"></i></a>
    <a href="purchaseList.php" title="Cart"><i class="fas fa-cart-shopping"></i></a>
    <a href="checkoutPending.php" title="Orders"><i class="fa-solid fa-shopping-bag"></i></a>
  </div>

  <!-- Burger button for mobile -->
  <button class="burger" id="burgerBtn" aria-label="Open menu" title="Menu">≡</button>
</header>

<!-- Desktop menu -->
<div class="navbar">
  <a href="checkoutPending.php">Pending</a>
  <a href="checkoutPreparing.php">Preparing</a>
  <a href="checkoutToReceive.php">Pick-up/Out-for-Delivery</a>
  <a href="checkoutToCompleted.php">Completed</a>
</div>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
  <!-- <form method="GET" action="checkoutToCompleted.php" class="search-bar">
    <input type="text" name="search" placeholder="Search orders..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit"><i class="fas fa-search"></i></button>
  </form> -->
  <div class="icons">
    <a href="notification.php" title="Notification" style="position:relative;">
      <i class="fas fa-bell"></i>
      <span style="position:absolute;top:-6px;right:-6px;background:red;color:white;font-size:0.7rem;padding:2px 6px;border-radius:50%;font-weight:bold;"><?= $new_notifs ?></span>
    </a>
    <a href="profile.php" title="Profile"><i class="fas fa-user"></i></a>
    <a href="purchaseList.php" title="Cart"><i class="fas fa-cart-shopping"></i></a>
    <a href="checkoutPending.php" title="Orders"><i class="fa-solid fa-shopping-bag"></i></a>
  </div>
  <nav class="navbar">
    <a href="checkoutPending.php">Pending</a>
    <a href="checkoutPreparing.php">Preparing</a>
    <a href="checkoutToReceive.php">Pick-up/Out-for-Delivery</a>
    <a href="checkoutToCompleted.php">Completed</a>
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
<?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <?php if($row['type'] == 'verification'): ?>
            <div class="notification <?= $row['status'] ?>">
                Your shop <strong><?= htmlspecialchars($row['shop_name']) ?></strong> has been 
                <strong><?= ucfirst($row['status']) ?></strong> by admin.
                <small><?= $row['submitted_at'] ?></small>
            </div>
        <?php else: ?>
            <div class="notification <?= strtolower($row['status']) ?>">
                Your order at <strong><?= htmlspecialchars($row['shop_name']) ?></strong> is 
                <strong><?= $row['status'] ?></strong>.
                <small><?= $row['submitted_at'] ?></small>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; color:#ccc;">No notifications.</p>
<?php endif; ?>
<?php
// Count total notifications
$count_sql = "SELECT COUNT(*) AS total FROM (
    $sql_verif UNION ALL $sql_orders
) AS all_notifs";

$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ii", $user_id, $user_id);
$count_stmt->execute();
$count_res = $count_stmt->get_result()->fetch_assoc();
$total_notifs = $count_res['total'];

$total_pages = ceil($total_notifs / $limit);
?>
</main>
<!-- Pagination -->
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">&laquo; Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $total_pages): ?>
        <a href="?page=<?= $page + 1 ?>">Next &raquo;</a>
    <?php endif; ?>
</div>

<script>
// Burger toggle
const burgerBtn = document.getElementById('burgerBtn');
const mobileMenu = document.getElementById('mobileMenu');
let mobileOpen = false;

if(burgerBtn){
  burgerBtn.addEventListener('click', (e)=>{
    e.stopPropagation();
    mobileOpen = !mobileOpen;
    mobileMenu.style.display = mobileOpen ? 'block' : 'none';
    mobileMenu.setAttribute('aria-hidden', mobileOpen ? 'false' : 'true');
  });

  document.addEventListener('click', (e)=>{
    if(!mobileOpen) return;
    if(!mobileMenu.contains(e.target) && e.target !== burgerBtn){
      mobileOpen = false;
      mobileMenu.style.display = 'none';
      mobileMenu.setAttribute('aria-hidden','true');
    }
  });
}
</script>
<script src="JS/notificationBell.js"></script>
</body>
</html>
