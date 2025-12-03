<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    echo '
    <!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
    <title>Access Denied</title>
    <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
    <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
    body{display:flex;justify-content:center;align-items:center;height:100vh;background:#11001a;color:white;font-family:Poppins,sans-serif}
    .modal{background:rgba(42,0,56,0.9);padding:40px;border-radius:12px;text-align:center;border:1px solid #a81ea8;box-shadow:0 0 25px rgba(168,30,168,.5);}
    button{background:#25d66f;border:none;padding:12px 32px;color:white;border-radius:8px;font-weight:600;cursor:pointer}
    button:hover{background:#2ecc71}
    </style></head><body>
    <div class="modal"><h2>Access Denied</h2><p>Please log in as an Owner to continue.</p>
    <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button></div></body></html>';
    exit();
}
// Database Conenction
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
 include '../backend/DBconnection.php';
 
$user_id = $_SESSION['user_id'];

// --- Handle Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $shop_name = $_POST['shop_name'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $password = $_POST['password'];

    // --- Update users ---
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sqlUser = "UPDATE users SET name=?, email=?, contact_number=?, address=?, password=? WHERE id=?";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bind_param("sssssi", $name, $email, $contact_number, $address, $hashedPassword, $user_id);
    } else {
        $sqlUser = "UPDATE users SET name=?, email=?, contact_number=?, address=? WHERE id=?";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bind_param("ssssi", $name, $email, $contact_number, $address, $user_id);
    }
    $stmtUser->execute();
    $stmtUser->close();

    // --- Update shop info ---
    $sqlShop = "UPDATE flowershopowners SET name=?, shop_name=?, longitude=?, latitude=? WHERE user_id=?";
    $stmtShop = $conn->prepare($sqlShop);
    $stmtShop->bind_param("ssssi", $name, $shop_name, $longitude, $latitude, $user_id);
    $stmtShop->execute();
    $stmtShop->close();

    // --- Handle File Uploads ---
    $uploadDir = "../uploads/";
    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

    $barangay_clearance = $business_permit = $sss_philhealth_pagibig = "";

    function uploadFile($fileInput, $uploadDir, $prefix) {
        if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] == 0) {
            $ext = pathinfo($_FILES[$fileInput]['name'], PATHINFO_EXTENSION);
            $filePath = $uploadDir . $prefix . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES[$fileInput]['tmp_name'], $filePath);
            return $filePath;
        }
        return null;
    }

    $barangay_clearance = uploadFile('barangay_clearance', $uploadDir, 'barangay');
    $business_permit = uploadFile('business_permit', $uploadDir, 'business');
    $sss_philhealth_pagibig = uploadFile('sss_philhealth_pagibig', $uploadDir, 'sss');

    // --- Update verification table ---
    $sqlCheck = "SELECT * FROM verification WHERE user_id=?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $user_id);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result();

    if ($resCheck->num_rows > 0) {
        $sqlVer = "UPDATE verification 
                   SET barangay_clearance=COALESCE(?, barangay_clearance), 
                       business_permit=COALESCE(?, business_permit),
                       sss_philhealth_pagibig=COALESCE(?, sss_philhealth_pagibig)
                   WHERE user_id=?";
        $stmtVer = $conn->prepare($sqlVer);
        $stmtVer->bind_param("sssi", $barangay_clearance, $business_permit, $sss_philhealth_pagibig, $user_id);
    } else {
        $sqlVer = "INSERT INTO verification (user_id, barangay_clearance, business_permit, sss_philhealth_pagibig) VALUES (?, ?, ?, ?)";
        $stmtVer = $conn->prepare($sqlVer);
        $stmtVer->bind_param("isss", $user_id, $barangay_clearance, $business_permit, $sss_philhealth_pagibig);
    }

    $stmtVer->execute();
    $stmtVer->close();

    // header("Location: editOwnerProfile.php");
    header("Location: ownerProfile.php?updated=1");
    exit();
}

// --- Fetch profile ---
$sql = "
    SELECT 
        u.name, u.email, u.contact_number, u.address,
        f.shop_name, f.longitude, f.latitude,
        v.barangay_clearance, v.business_permit, v.sss_philhealth_pagibig
    FROM users u
    JOIN flowershopowners f ON u.id = f.user_id
    LEFT JOIN verification v ON u.id = v.user_id
    WHERE u.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$owner = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Owner Profile</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif}
body{background:#1a0026;color:white;min-height:100vh}
header{background:#11001a;padding:12px 30px;border-bottom:2px solid #660066}
.logo img{height:55px;border-radius:8px}
.main-content{width:95%;max-width:700px;margin:40px auto;padding:20px}
.card{background:#2a0038;border:1px solid #660066;border-radius:12px;padding:25px;margin-bottom:20px}
.info{margin-bottom:15px}
.info label{font-weight:bold;display:block;margin-bottom:5px}
input[type="text"],input[type="email"],input[type="password"],input[type="file"]{width:100%;padding:10px;border-radius:8px;border:1px solid #660066;background:#1a0026;color:white}
button{background:#660066;color:white;border:none;padding:10px 25px;border-radius:30px;cursor:pointer;margin:5px}
button:hover{background:#a81ea8}
img.preview{width:100%;max-width:250px;border-radius:8px;margin-top:8px;border:1px solid #660066}
</style>
</head>
<body>

<header><div class="logo"><img src="Images/PetaLink_logo.png" alt="logo"></div></header>

<div class="main-content">
    <div class="card" id="display-section">
        <h2 style="text-align:center;color:#ff66cc;">Owner Profile</h2>
        <div class="info"><label>Name:</label><p><?= htmlspecialchars($owner['name']) ?></p></div>
        <div class="info"><label>Email:</label><p><?= htmlspecialchars($owner['email']) ?></p></div>
        <div class="info"><label>Contact:</label><p><?= htmlspecialchars($owner['contact_number']) ?></p></div>
        <div class="info"><label>Shop Name:</label><p><?= htmlspecialchars($owner['shop_name']) ?></p></div>
        <div class="info"><label>Barangay Clearance:</label><?php if($owner['barangay_clearance']) echo "<img src='{$owner['barangay_clearance']}' class='preview'>"; ?></div>
        <div class="info"><label>Business Permit:</label><?php if($owner['business_permit']) echo "<img src='{$owner['business_permit']}' class='preview'>"; ?></div>
        <div class="info"><label>SSS / PhilHealth / Pag-IBIG:</label><?php if($owner['sss_philhealth_pagibig']) echo "<img src='{$owner['sss_philhealth_pagibig']}' class='preview'>"; ?></div>
        <div style="text-align:center;"><button id="edit-btn">Edit Profile</button></div>
    </div>

    <form method="POST" enctype="multipart/form-data" id="edit-form" class="card" style="display:none;">
        <h2 style="text-align:center;color:#ff66cc;">Edit Profile</h2>
        <div class="info"><label>Name:</label><input type="text" name="name" value="<?= htmlspecialchars($owner['name']) ?>" required></div>
        <div class="info"><label>Email:</label><input type="email" name="email" value="<?= htmlspecialchars($owner['email']) ?>" required></div>
        <div class="info"><label>Contact:</label><input type="text" name="contact_number" value="<?= htmlspecialchars($owner['contact_number']) ?>" required></div>
        <div class="info"><label>Shop Name:</label><input type="text" name="shop_name" value="<?= htmlspecialchars($owner['shop_name']) ?>"></div>
        <div class="info"><label>Password (optional):</label><input type="password" name="password" placeholder="Leave blank to keep current"></div>

        <div class="info"><label>Barangay Clearance (image):</label><input type="file" name="barangay_clearance" accept="image/*"></div>
        <div class="info"><label>Business Permit (image):</label><input type="file" name="business_permit" accept="image/*"></div>
        <div class="info"><label>SSS / PhilHealth / Pag-IBIG (image):</label><input type="file" name="sss_philhealth_pagibig" accept="image/*"></div>

        <div style="text-align:center;">
            <button type="submit">Save</button>
            <button type="button" id="cancel-btn">Cancel</button>
        </div>
    </form>
</div>

<script>
document.getElementById("edit-btn").onclick = ()=>{document.getElementById("display-section").style.display="none";document.getElementById("edit-form").style.display="block";}
document.getElementById("cancel-btn").onclick = ()=>{document.getElementById("edit-form").style.display="none";document.getElementById("display-section").style.display="block";}
</script>

</body>
</html>
