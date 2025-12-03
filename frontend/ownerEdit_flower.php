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

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid flower ID.");
}

$sql = "SELECT flowerName, price FROM anniversary WHERE id = ? AND owner_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $_SESSION['owner_id']);
$stmt->execute();
$result = $stmt->get_result();
$flower = $result->fetch_assoc();

if (!$flower) {
    die("Flower not found or access denied.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flowerName = $_POST['flowerName'];
    $price = $_POST['price'];

    $update = $conn->prepare("UPDATE anniversary SET flowerName = ?, price = ? WHERE id = ? AND owner_id = ?");
    $update->bind_param("sdii", $flowerName, $price, $id, $_SESSION['owner_id']);
    if ($update->execute()) {
        header("Location: manageFlowers.php");
        exit();
    } else {
        echo "Error updating flower.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Flower</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
</head>

<body>
<h2>Edit Flower</h2>
<form method="POST">
  Name: <input type="text" name="flowerName" value="<?= htmlspecialchars($flower['flowerName']) ?>" required><br>
  Price: <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($flower['price']) ?>" required><br>
  <button type="submit">Update</button>
</form>
</body>
</html>
