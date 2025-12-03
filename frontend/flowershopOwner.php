<?php
// Auth
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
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
            <p>You don\'t have permission to access this page.<br>Please log in as an Owner to continue.</p>
            <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
        </div>
    </body>
    </html>';
    exit();
}

$user_id = $_SESSION['user_id'];

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Database connection failed: " . $conn->connect_error);
// }
 include '../backend/DBconnection.php';

$stmt = $conn->prepare("SELECT name, contact_number, address, shop_name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $contact, $address, $shop_Name);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($shop_Name) ?> - Dashboard</title>

<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family: "Poppins", sans-serif; }
body { display:flex; height:100vh; background:#1a0026; color:white; overflow:hidden; }

/* ------------------------------ */
/* SIDEBAR DESKTOP */
/* ------------------------------ */
.sidebar {
  width: 260px;
  background: #11001a;
  color: white;
  display: flex;
  flex-direction: column;
  padding: 25px 15px;
  border-right: 2px solid #660066;
  z-index: 999;
  transition: 0.3s ease;
}

.sidebar h3 {
  font-size: 20px;
  text-align:center;
  color:#a81ea8ff;
  margin-bottom:20px;
  font-weight:600;
}
.sidebar p {
  font-size:14px;
  line-height:1.6;
  margin-bottom:25px;
  background: #2a0038;
  padding:12px;
  border-radius:10px;
  border: 1px solid #660066;
  color:#eee;
}
.sidebar a {
  display:flex;
  align-items:center;
  gap:12px;
  margin:6px 0;
  padding:12px;
  color:white;
  font-weight:500;
  text-decoration:none;
  border-radius:8px;
  background:#1a0026;
  border: 1px solid #660066;
  transition:all 0.3s ease;
}
.sidebar a:hover {
  background:#660066;
  border-color:#ff66cc;
  /* transform:translateX(4px); */
}

.sidebarTab {
  overflow-y:auto;
  max-height:100vh;
}

/* ------------------------------ */
/* BURGER MENU BUTTON */
/* ------------------------------ */
.burger-btn {
  display:none;
  position:absolute;
  top:15px;
  left:15px;
  font-size:22px;
  color:white;
  z-index:1001;
  cursor:pointer;
}

/* ------------------------------ */
/* MAIN AREA */
/* ------------------------------ */
.main {
  flex-grow:1;
  display:flex;
  flex-direction:column;
}
.iframe-container { flex-grow:1; overflow:hidden; }
iframe { width:100%; height:100%; border:none; }

/* ------------------------------ */
/* MOBILE RESPONSIVE */
/* ------------------------------ */
@media(max-width:900px){

  .burger-btn { display:block; margin-top:8px; margin-right: 2px;}

  .sidebar {
      position:fixed;
      left:-260px;
      top:0;
      height:100%;
      width:260px;
  }

  .sidebar.active {
      left:0;
  }

  .main {
    margin-left:0;
  }
}
</style>

</head>
<body>

<!-- BURGER BUTTON -->
<div class="burger-btn" onclick="toggleSidebar()">
  <i class="fas fa-bars"></i>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <h3>DASHBOARD</h3>
  <p>
    <strong>Shop Name:</strong> <?= htmlspecialchars($shop_Name) ?><br>
    <strong>Name:</strong> <?= htmlspecialchars($name) ?><br>
    <strong>Contact:</strong> <?= htmlspecialchars($contact) ?><br>
    <strong>Address:</strong> <?= htmlspecialchars($address) ?>
  </p>

  <div class="sidebarTab">
    <a href="ownerProfile.php" target="mainFrame"><i class="fas fa-user"></i> Profile</a>
    <a href="ownerCategory_anniversary.php" target="mainFrame" style="background: #660066;"><i class="fas fa-seedling"></i> Manage Flowers</a>
    <a href="orders.php" target="mainFrame"><i class="fas fa-box"></i> View Orders</a>
    <a href="ownerFeedback.php" target="mainFrame"><i class="fas fa-star"></i> Feedback & Ratings</a>
    <a href="shopOwner_reports.php" target="mainFrame"><i class="fas fa-book"></i> Reports</a>
    <a href="../backend/logout.php" class="logout" style="background:#e74c3c"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">
  <div class="iframe-container">
    <iframe name="mainFrame" src="ownerCategory_anniversary.php"></iframe>
  </div>
</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
}
</script>
<script>
  const links = document.querySelectorAll('a[target="mainFrame"]');

  links.forEach(link => {
    link.addEventListener('click', function() {
      // Remove background from all links
      links.forEach(l => l.style.background = '');
      // Apply background to clicked link
      this.style.background = '#660066';
      this.style.color = 'white'; // optional for readability
    });
  });
</script>

</body>
</html>
