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
            * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }
            body { height:100vh; display:flex; justify-content:center; align-items:center; background:radial-gradient(circle at top left,#1a0026,#11001a); color:white; overflow:hidden; }
            .modal { background: rgba(42,0,56,0.9); border:1px solid #a81ea8; border-radius:16px; padding:40px 60px; text-align:center; box-shadow:0 0 25px rgba(168,30,168,0.5); backdrop-filter:blur(15px); max-width:420px; animation:fadeIn 0.5s ease; }
            .modal img { height:80px; margin-bottom:20px; border-radius:10px; }
            .modal h2 { color:#ff66cc; font-size:1.6rem; margin-bottom:10px; }
            .modal p { color:#ddd; font-size:1rem; margin-bottom:30px; }
            .modal button { background:#25d66f; border:none; padding:12px 32px; color:white; border-radius:8px; font-weight:600; font-size:1rem; cursor:pointer; transition:0.3s; }
            .modal button:hover { background:#2ecc71; transform:scale(1.05); }
            @keyframes fadeIn { from { opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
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
// if ($conn->connect_error) {
//     die("Database connection failed: " . $conn->connect_error);
// }
include '../backend/DBconnection.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
body { display:flex; height:100vh; background:#1a0026; color:white; overflow:hidden; position:relative; }

/* Sidebar */
.sidebar {
  width:260px;
  background:#11001a;
  color:white;
  display:flex;
  flex-direction:column;
  padding:25px 15px;
  border-right:2px solid #660066;
  transition: transform 0.3s ease;
  z-index:1000;
}
.sidebar h3 { font-size:20px; text-align:center; color:#a81ea8ff; margin-bottom:20px; font-weight:600; }
.sidebar p { font-size:14px; line-height:1.6; margin-bottom:25px; background:#2a0038; padding:12px; border-radius:10px; border:1px solid #660066; color:#eee; }
.sidebar p strong { color:#a81ea8ff; }
.sidebar a { display:flex; align-items:center; gap:12px; margin:6px 0; padding:12px; color:white; font-weight:500; text-decoration:none; border-radius:8px; background:#1a0026; border:1px solid #660066; transition: all 0.3s ease; }
.sidebar a:hover { background:#660066; color:white; border-color:#ff66cc; transform:translateX(4px); }

/* Main Content */
.main { flex-grow:1; display:flex; flex-direction:column; }
.iframe-container { flex-grow:1; overflow:hidden; }
iframe { width:100%; height:100%; border:none; }
.logo { display:flex; justify-content:center; align-items:center; margin-bottom:20px; border:2px solid #660066; border-radius:20px; }
.logo img { height:150px; border-radius:8px; }

/* Burger Menu */
.burger { display:none; font-size:24px; cursor:pointer; position:fixed; top:15px; left:7px; z-index:1100; color:white; }
.sidebar.active { transform: translateX(0); }
.overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:900; transition:0.3s; }
.overlay.active { display:block; }

@media(max-width:900px){
  body { flex-direction:column; }
  .sidebar { position:fixed; top:0; left:0; height:100%; transform:translateX(-100%); flex-direction:column; justify-content:flex-start; padding-top:60px; }
  .sidebar h3,.sidebar p { display:none; }
  .sidebar a { margin:10px 0; font-size:16px; padding:10px; }
  .main { width:100%; }
  .burger { display:block; }
}
</style>
</head>
<body>

<!-- Overlay -->
<div class="overlay" id="overlay"></div>

<!-- Burger Icon -->
<span class="burger" id="burger"><i class="fas fa-bars"></i></span>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="back-btn">
      <a href="home.php"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="logo">
      <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
    </div>
    <a href="account.php" target="mainFrame" style="background: #660066;"><i class="fas fa-user"></i>Account</a>
    <a href="accountUpgrade.php" target="mainFrame"><i class="fas fa-user"></i>Create Seller Account</a>
    <a href="helpSupport.php" target="mainFrame"><i class="fas fa-star"></i>Help and Support</a>
    <a href="about.php" target="mainFrame"><i class="fas fa-star"></i>About</a>
    <a href="../backend/logout.php" class="logout" style="background:#e74c3c"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
  <div class="iframe-container">
    <iframe name="mainFrame" src="account.php"></iframe>
  </div>
</div>

<script>
// Burger toggle with overlay
const burger = document.getElementById('burger');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');

function toggleSidebar() {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

burger.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', toggleSidebar);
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
