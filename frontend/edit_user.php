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

// Database connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
 include '../backend/DBconnection.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("No user ID provided.");
}

$id = intval($_GET['id']);

// ✅ Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $role, $id);

   if ($stmt->execute()) {
    echo '
    <div id="successModal" class="modal">
        <div class="modal-content">
            <h3>✅ Update Successful</h3>
            <p>The user details have been updated successfully.</p>
            <button onclick="window.location.href=\'manage_customers.php\'">OK</button>
        </div>
    </div>
    <style>
      .modal {
        display:flex;
        justify-content:center;
        align-items:center;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,0.7);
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

// ✅ Fetch current user data
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $email, $role);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
body { height:100vh; background:#1a0026; color:white; overflow:hidden; display:flex; flex-direction:column; }

/* Header */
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
}

/* Container */
.container {
  flex-grow:1;
  overflow-y:auto;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:20px;
}

/* Form Card */
.form-container {
  background:#2a0038;
  border:1px solid #660066;
  border-radius:12px;
  padding:30px 40px;
  width:100%;
  max-width:600px;
  box-shadow:0 8px 24px rgba(0,0,0,0.3);
}
.form-container h2 {
  text-align:center;
  margin-bottom:25px;
  color:#a81ea8ff;
}
label {
  display:block;
  margin-bottom:6px;
  font-weight:500;
  color:#fff;
}
input, select {
  width:100%;
  padding:10px 12px;
  border:1px solid #660066;
  border-radius:8px;
  background:#1a0026;
  color:white;
  outline:none;
  margin-bottom:18px;
  font-size:14px;
}
input:focus, select:focus {
  border-color:#ff66cc;
}
button {
  width:100%;
  background:#25d66f;
  color:white;
  border:none;
  padding:12px;
  font-size:16px;
  border-radius:8px;
  cursor:pointer;
  font-weight:600;
  transition:0.3s;
}
button:hover { background:#2ecc71; transform:scale(1.03); }

/* Back Button */
.back-btn {
  margin: 15px 20px;
  padding: 8px 16px;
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

/* Responsive */
@media(max-width:600px){
  .form-container { padding:20px; }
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

<button class="back-btn" onclick="window.history.back()">Back</button>

<div class="container">
  <div class="form-container">
    <h2>Edit User Details</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

      <label>Role</label>
      <select name="role" required>
        <option value="customer" <?= $role == "customer" ? "selected" : "" ?>>Customer</option>
        <option value="owner" <?= $role == "owner" ? "selected" : "" ?>>Owner</option>
        <option value="admin" <?= $role == "admin" ? "selected" : "" ?>>Admin</option>
      </select>

      <button type="submit">Update User</button>
    </form>
  </div>
</div>

</body>
</html>
