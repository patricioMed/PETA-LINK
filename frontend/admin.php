<?php
// admin.php - PETAlink Admin Dashboard
error_reporting(E_ALL);
ini_set('display_errors', 1);

// $host = "localhost";
// $user = "root";
// $pass = "patricioMed";
// $dbname = "project_petalink";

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
            <button onclick="window.location.href=\'../frontend/login.php\'">Exit</button>
        </div>
    </body>
    </html>
    ';
    exit();
}

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) { die("Database connection failed: " . $conn->connect_error); }
// Database Connection
include '../backend/DBconnection.php';

// Get counts
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalOwners = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='owner'")->fetch_assoc()['total'];
$totalCustomers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='customer'")->fetch_assoc()['total'];
$totalShops = $conn->query("SELECT COUNT(*) as total FROM flowershopowners")->fetch_assoc()['total'];

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>PETAlink Admin</title>
    <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .dashboard { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex: 1; text-align: center; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #333; color: white; }
        .btn { padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
        .edit { background: #007bff; color: white; }
        .delete { background: #dc3545; color: white; }
    </style>
</head>
<body>

<h1>PETAlink Admin Dashboard</h1>

<div class="dashboard">
    <div class="card">👤 Total Users: <b><?php echo $totalUsers; ?></b></div>
    <div class="card">🏬 Owners: <b><?php echo $totalOwners; ?></b></div>
    <div class="card">🛒 Customers: <b><?php echo $totalCustomers; ?></b></div>
    <div class="card">🌸 Shops: <b><?php echo $totalShops; ?></b></div>
</div>

<h2>Registered Users</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Contact</th>
        <th>Shop</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $users->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo ucfirst($row['role']); ?></td>
        <td><?php echo $row['contact_number']; ?></td>
        <td><?php echo $row['shop_name'] ?: 'N/A'; ?></td>
        <td>
            <button class="btn edit">Edit</button>
            <button class="btn delete">Delete</button>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
<?php $conn->close(); ?>
