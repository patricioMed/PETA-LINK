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
    </html>
    ';
    exit();
}

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
include '../backend/DBconnection.php';

$user_id        = $_SESSION['user_id'];
$shop_name      = trim($_POST['shop_name']);
$address        = trim($_POST['address']);
$contact_number = trim($_POST['contact_number']);
$map_link       = trim($_POST['map_link']);

// ✅ Handle image upload
$shop_image = null;
if (isset($_FILES['shop_image']) && $_FILES['shop_image']['error'] === UPLOAD_ERR_OK) {
    $uploads_dir = '../frontend/uploads/';
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0777, true);
    }

    $file_name = time() . '_' . basename($_FILES['shop_image']['name']);
    $target_path = $uploads_dir . $file_name;

    if (move_uploaded_file($_FILES['shop_image']['tmp_name'], $target_path)) {
        $shop_image = $target_path;
    }
}

// ✅ Check if shop already exists
$check_sql = "SELECT * FROM flowershopowners WHERE user_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $user_id);
$check_stmt->execute();
$existing_shop = $check_stmt->get_result()->fetch_assoc();

// ✅ Update or Insert logic
if ($existing_shop) {
    // Update
    if ($shop_image) {
        $update_sql = "UPDATE flowershopowners 
                       SET shop_name=?, address=?, contact_number=?, map_link=?, shop_image=? 
                       WHERE user_id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssssi", $shop_name, $address, $contact_number, $map_link, $shop_image, $user_id);
    } else {
        $update_sql = "UPDATE flowershopowners 
                       SET shop_name=?, address=?, contact_number=?, map_link=? 
                       WHERE user_id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ssssi", $shop_name, $address, $contact_number, $map_link, $user_id);
    }
    $stmt->execute();

} else {
    // Insert new shop
    $insert_sql = "INSERT INTO flowershopowners (user_id, shop_name, address, contact_number, map_link, shop_image) 
                   VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("isssss", $user_id, $shop_name, $address, $contact_number, $map_link, $shop_image);
    $stmt->execute();
}

// ✅ Redirect back to manageShop.php
header("Location: manageShop.php");
exit();
?>
