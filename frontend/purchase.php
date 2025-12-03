<?php
// if ($_SERVER["REQUEST_METHOD"] === "POST") {
//     $flower = $_POST['flowerName'];
//     $price = floatval($_POST['price']);
//     $quantity = intval($_POST['quantity']);
//     $total = $price * $quantity;

//     echo "<h2>Thank you for your purchase!</h2>";
//     echo "<p>You ordered <strong>$quantity</strong> of <strong>$flower</strong>.</p>";
//     echo "<p>Total: <strong>$" . number_format($total, 2) . "</strong></p>";
//     echo "<a href='index.php'>← Back to Galleryw</a>";
//     echo "<a href='purchaseList.php'>← Purchases</a>";
// } else {
//     header("Location: index.php");
//     exit();
// }

// session_start();

// if (!isset($_SESSION['user_id'])) {
//     header("Location: loginCustomers.php");
//     exit();
// }

// if ($_SERVER["REQUEST_METHOD"] === "POST") {
//     $user_id = $_SESSION['user_id'];
//     $flower = $_POST['flowerName'];
//     $price = floatval($_POST['price']);
//     $quantity = intval($_POST['quantity']);
//     $total = $price * $quantity;

//     // DB connection
//     $conn = new mysqli("localhost", "root", "patricioMed", "petalinkKathstone");
//     if ($conn->connect_error) {
//         die("Connection failed: " . $conn->connect_error);
//     }

//     // Insert purchase with user_id and flower_id
//     $stmt = $conn->prepare("INSERT INTO purchases (user_id, flowerName, price, quantity, total, purchase_date) VALUES (?, ?, ?, ?, ?, NOW())");
//     $stmt->bind_param("isddi", $user_id, $flower, $price, $quantity, $total);

//     if ($stmt->execute()) {
//         // Redirect to purchase list page (showing all purchases for user)
//         header("Location: purchaseList.php");
//         exit();
//     } else {
//         echo "<h2>Error processing purchase. Please try again.</h2>";
//         echo "<a href='shop.php'>← Back to Gallery</a>";
//     }

//     $stmt->close();
//     $conn->close();
// } else {
//     header("Location: shop.php");
//     exit();
// }
?>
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id  = $_SESSION['user_id'];
    $flower   = $_POST['flowerName'];
    $price    = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $total    = $price * $quantity;

    // Database connection
    // $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
    // if ($conn->connect_error) {
    //     die("Connection failed: " . $conn->connect_error);
    // }
    include '../backend/DBconnection.php';

    // ✅ Get flower_id + owner_id from flowers table
  $owner_id = intval($_POST['owner_id']);
$flower_id = null;

// Lookup flower by name + owner_id
$lookup = $conn->prepare("SELECT flower_id FROM flowers WHERE flowerName = ? AND owner_id = ? LIMIT 1");
$lookup->bind_param("si", $flower, $owner_id);
$lookup->execute();
$lookup->bind_result($flower_id);
$lookup->fetch();
$lookup->close();


    if (!$flower_id || !$owner_id) {
        echo "<h2>Error: Could not find flower details.</h2>";
        echo "<a href='shop.php'>← Back to Gallery</a>";
        exit();
    }

    // ✅ Insert purchase with user_id, flower_id, owner_id
    $stmt = $conn->prepare("INSERT INTO purchases 
        (user_id, flowerName, price, quantity, total, purchase_date, flower_id, owner_id) 
        VALUES (?, ?, ?, ?, ?, NOW(), ?, ?)");
    $stmt->bind_param("isddiis", $user_id, $flower, $price, $quantity, $total, $flower_id, $owner_id);

    if ($stmt->execute()) {
        // Redirect to purchase list page
        header("Location: purchaseList.php");
        exit();
    } else {
        echo "<h2>Error processing purchase. Please try again.</h2>";
        echo "<a href='shop.php'>← Back to Gallery</a>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: shop.php");
    exit();
}
?>
