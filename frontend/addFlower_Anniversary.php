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

$owner_id = $_SESSION['owner_id'];

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
include '../backend/DBconnection.php';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flowerName = $_POST['flowerName'];
    $price = $_POST['price'];

    $image = $_FILES['image'];
    $targetDir = "uploads/";
    $imageName = basename($image["name"]);
    $targetFile = $targetDir . time() . "_" . $imageName;

    // Only allow specific types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

    if (in_array($ext, $allowedTypes)) {
        if (move_uploaded_file($image["tmp_name"], $targetFile)) {
            // Save to database with owner_id
            $stmt = $conn->prepare("INSERT INTO anniversary (owner_id, flowerName, price, image_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isis", $owner_id, $flowerName, $price, $targetFile);

            if ($stmt->execute()) {
                echo "<p style='color:green;'>Flower added successfully!</p>";
            } else {
                echo "<p style='color:red;'>Database error: " . $stmt->error . "</p>";
            }

            $stmt->close();
        } else {
            echo "<p style='color:red;'>Failed to upload image.</p>";
        }
    } else {
        echo "<p style='color:red;'>Invalid image type. Allowed: JPG, PNG, GIF, WEBP.</p>";
    }
}

$conn->close();
?>

<!-- Upload Form -->
<!DOCTYPE html>
<html>
<head>
  <title>Add Flower</title>
  <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
</head>
<body>
  <h2>Add New Flower</h2>
  <form action="" method="post" enctype="multipart/form-data">
    <label>Flower Name:</label><br>
    <input type="text" name="flowerName" required><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" required><br><br>

    <label>Select Image:</label><br>
    <input type="file" name="image" accept="image/*" required><br><br>

    <input type="submit" value="Add Flower">
  </form>
</body>
</html>
