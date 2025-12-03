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

$user_id = $_SESSION['user_id'];

// 🔒 Get the role from users table
$role_query = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
$role_query->bind_param("i", $user_id);
$role_query->execute();
$role_query->bind_result($role);
$role_query->fetch();
$role_query->close();

// ❌ Block if not flower shop owner
if ($role !== 'owner') {
    echo "<h2>Access Denied. You are not authorized to view this page.</h2>";
    exit();
}

// ✅ Retrieve all orders made by customers
$sql = "SELECT 
            ch.user_id, 
            u.name AS customer_name, 
            ch.flowerName, 
            ch.price, 
            ch.quantity, 
            ch.total, 
            ch.purchase_date, 
            ch.payment_method
        FROM 
            checkout_history ch
        JOIN 
            users u ON ch.user_id = u.user_id
        WHERE 
            u.role = 'customer'
        ORDER BY 
            ch.purchase_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Orders</title>
  <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 40px;
      background: #f3f3f3;
    }
    h2 {
      text-align: center;
      color: #188043;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      margin-top: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background-color: #188043;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
  </style>
</head>
<body>
  <h2>All Customer Orders</h2>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <tr>
        <th>Customer</th>
        <th>Flower</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Purchase Date</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= htmlspecialchars($row['flowerName']) ?></td>
          <td>₱<?= number_format($row['price'], 2) ?></td>
          <td><?= $row['quantity'] ?></td>
          <td>₱<?= number_format($row['total'], 2) ?></td>
          <td><?= htmlspecialchars($row['payment_method']) ?></td>
          <td><?= htmlspecialchars($row['purchase_date']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No orders found.</p>
  <?php endif; ?>

<?php $conn->close(); ?>
</body>
</html>
