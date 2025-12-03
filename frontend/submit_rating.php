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

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
include '../backend/DBconnection.php';

$user_id  = $_SESSION['user_id'];
$order_id = isset($_POST['flower_id']) ? intval($_POST['flower_id']) : 0; // order id from checkout_history
$rating   = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$feedback = isset($_POST['feedback']) ? trim($_POST['feedback']) : "";

if ($order_id > 0 && $rating >= 1 && $rating <= 5 && !empty($feedback)) {
    // Update checkout_history with rating and feedback
    $sql = "UPDATE checkout_history 
            SET rating = ?, feedback = ? 
            WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isii", $rating, $feedback, $order_id, $user_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "✅ Thank you for your feedback!";
    } else {
        $_SESSION['message'] = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    $_SESSION['message'] = "⚠️ Invalid rating or feedback.";
}

$conn->close();

// Redirect back to Completed Orders
header("Location: checkoutToCompleted.php");
exit();

    
    
    // session_start();
    // if (!isset($_SESSION['user_id'])) {
    //     die("Unauthorized");
    // }

    // $conn = new mysqli("localhost", "root", "patricioMed", "petalinkKathstone");
    // if ($conn->connect_error) {
    //     die("Connection failed: " . $conn->connect_error);
    // }
    // $user_id = $_SESSION['user_id'];
    // $flower_id = intval($_POST['flower_id']);
    // $category = $_POST['category'];
    // $rating = intval($_POST['rating']);
    // $feedback = trim($_POST['feedback']);

    // // Prevent duplicate rating by same user for same product
    // $check_sql = "SELECT rating_id FROM ratings WHERE user_id = ? AND flower_id = ? AND flower_category = ?";
    // $stmt = $conn->prepare($check_sql);
    // $stmt->bind_param("iis", $user_id, $flower_id, $category);
    // $stmt->execute();
    // $stmt->store_result();

    // if ($stmt->num_rows > 0) {
    //     echo "You already rated this product.";
    //     exit();
    // }

    // $stmt = $conn->prepare("INSERT INTO ratings (user_id, flower_category, flower_id, rating, feedback) VALUES (?, ?, ?, ?, ?)");
    // $stmt->bind_param("isiis", $user_id, $category, $flower_id, $rating, $feedback);

    // if ($stmt->execute()) {
    //     header("Location: details.php?id=$flower_id");
    // } else {
    //     echo "Error: " . $stmt->error;
    // }
    ?>
