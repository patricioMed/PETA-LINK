<?php
// Auth
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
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
            <p>You don\'t have permission to access this page.<br>Please log in as an Admin to continue.</p>
            <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
        </div>
    </body>
    </html>
    ';
    exit();
}

// ✅ Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

// Database connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
 include '../backend/DBconnection.php';

// ✅ Update record
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $owner_id = intval($_POST['owner_id']);
    $shop_name = $_POST['shop_name'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : NULL;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : NULL;

    $stmt = $conn->prepare("UPDATE flowershopowners 
        SET shop_name=?, name=?, email=?, contact_number=?, latitude=?, longitude=? 
        WHERE owner_id=?");
    $stmt->bind_param("ssssdsi", $shop_name, $name, $email, $contact_number, $latitude, $longitude, $owner_id);

    if ($stmt->execute()) {
        echo '
        <div id="successModal" class="modal">
            <div class="modal-content">
                <h3>✅ Update Successful</h3>
                <p>The shop owner details have been updated successfully.</p>
                <button onclick="window.location.href=\'manage_shopOwners.php\'">OK</button>
            </div>
        </div>
        <style>
          .modal {
            display:flex;
            justify-content:center;
            align-items:center;
            position:fixed;
            inset:0;
            background: #11001a;
            z-index:9999;
          }
          .modal-content {
            background:#2a0038;
            border:1px solid #a81ea8ff;
            border-radius:12px;
            padding:30px 40px;
            text-align:center;
            color:white;
            box-shadow:0 4px 20px rgba(0,0,0,0.5);
          }
          .modal-content h3 {
            color:#a81ea8ff;
            margin-bottom:10px;
          }
          .modal-content button {
            margin-top:15px;
            background:#25d66f;
            border:none;
            padding:10px 30px;
            border-radius:8px;
            font-weight:600;
            color:white;
            cursor:pointer;
            transition:0.3s;
          }
          .modal-content button:hover {
            background:#2ecc71;
          }
        </style>
        <script>
          document.addEventListener("DOMContentLoaded", () => {
            document.getElementById("successModal").style.display = "flex";
          });
        </script>';
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    exit;
}

// ✅ Fetch current data
if (!isset($_GET['id'])) {
    die("No owner ID provided.");
}
$owner_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT shop_name, name, email, contact_number, latitude, longitude FROM flowershopowners WHERE owner_id=?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$stmt->bind_result($shop_name, $name, $email, $contact_number, $latitude, $longitude);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Shop Owner</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family: "Poppins", sans-serif; }
body { height:100vh; background:#1a0026; color:white; overflow-y:auto; }

.header {
  display:flex;
  align-items:center;
  justify-content:space-between;
  background:#11001a;
  border-bottom:2px solid #660066;
  padding:10px 20px;
}
.header-left {
  display:flex;
  align-items:center;
  gap:12px;
}
.header-left img {
  height:60px;
  border-radius:10px;
}
.logo-text {
  display:flex;
  flex-direction:column;
  line-height:1.2;
}
.logo-text span:first-child {
  font-size:1.4rem;
  font-weight:700;
  color:#a81ea8ff;
  letter-spacing:1px;
}
.tagline {
  font-size:0.8rem;
  font-weight:400;
  color:#ccc;
  letter-spacing:0.5px;
  margin-top:2px;
}

.container {
  padding:30px;
  flex-grow:1;
}
.form-container {
  background:#2a0038;
  border:1px solid #660066;
  border-radius:12px;
  padding:30px 40px;
  max-width:900px;
  margin:auto;
  box-shadow:0 8px 24px rgba(0,0,0,0.3);
}
.form-container h2 {
  text-align:center;
  color:#a81ea8ff;
  margin-bottom:25px;
  font-size:1.6rem;
}
.form-grid {
  display:grid;
  grid-template-columns: repeat(2, 1fr);
  gap:20px;
}
label {
  font-weight:500;
  margin-bottom:6px;
  display:block;
}
input {
  width:100%;
  padding:10px;
  border:1px solid #660066;
  border-radius:8px;
  background:#1a0026;
  color:white;
  outline:none;
}
input:focus {
  border-color:#a81ea8ff;
}
button {
  margin-top:30px;
  width:100%;
  padding:12px;
  background:#25d66f;
  border:none;
  border-radius:8px;
  color:white;
  font-weight:600;
  font-size:16px;
  transition:0.3s;
}
button:hover {
  background:#2ecc71;
  transform:scale(1.05);
  cursor:pointer;
}

.back-btn {
  margin:20px;
  padding:8px 16px;
  background:#660066;
  color:white;
  border:none;
  border-radius:6px;
  cursor:pointer;
  font-weight:500;
  transition:0.3s;
  width:100px;
}
.back-btn:hover { background:#a81ea8ff; }

@media(max-width:900px){
  .form-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<div class="header">
  <div class="header-left">
    <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
</div>

<button onclick="window.history.back()" class="back-btn">Back</button>

<div class="container">
  <div class="form-container">
    <h2>Edit Shop Owner Details</h2>
    <form method="POST" action="edit_shopOwner.php">
      <input type="hidden" name="owner_id" value="<?= htmlspecialchars($owner_id) ?>">

      <div class="form-grid">
        <div>
          <label>Shop Name</label>
          <input type="text" name="shop_name" value="<?= htmlspecialchars($shop_name) ?>" required>
        </div>
        <div>
          <label>Owner Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
        </div>
        <div>
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div>
          <label>Contact Number</label>
          <input type="text" name="contact_number" value="<?= htmlspecialchars($contact_number) ?>" required>
        </div>
        <div>
          <label>Latitude</label>
          <input type="text" name="latitude" value="<?= htmlspecialchars($latitude) ?>">
        </div>
        <div>
          <label>Longitude</label>
          <input type="text" name="longitude" value="<?= htmlspecialchars($longitude) ?>">
        </div>
      </div>

      <button type="submit">Update Owner</button>
    </form>
  </div>
</div>

</body>
</html>
