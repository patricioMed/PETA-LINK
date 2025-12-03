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
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
            body { height: 100vh; display: flex; justify-content: center; align-items: center; background: radial-gradient(circle at top left, #1a0026, #11001a); color: white; overflow: hidden; }
            .modal { background: rgba(42,0,56,0.9); border: 1px solid #a81ea8; border-radius: 16px; padding: 40px 60px; text-align: center; box-shadow: 0 0 25px rgba(168,30,168,0.5); backdrop-filter: blur(15px); max-width: 420px; animation: fadeIn 0.5s ease; }
            .modal img { height: 80px; margin-bottom: 20px; border-radius: 10px; }
            .modal h2 { color: #ff66cc; font-size: 1.6rem; margin-bottom: 10px; }
            .modal p { color: #ddd; font-size: 1rem; margin-bottom: 30px; }
            .modal button { background: #25d66f; border: none; padding: 12px 32px; color: white; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: 0.3s; }
            .modal button:hover { background: #2ecc71; transform: scale(1.05); }
            @keyframes fadeIn { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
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
// if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
include '../backend/DBconnection.php';
$user_id = $_SESSION['user_id'];

// Get owner_id and shop name
$stmt = $conn->prepare("SELECT owner_id, shop_name FROM flowershopowners WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $owner_id = $row['owner_id'];
    $shopName = $row['shop_name'];
} else {
    echo "<p>You are not registered as a flower shop owner.</p>";
    exit();
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_param = "%$search%";

// Fetch flowers purchased
$flowers_sql = "
    SELECT DISTINCT ch.flowerName
    FROM checkout_history ch
    JOIN users u ON ch.user_id = u.id
    WHERE ch.owner_id = ?
";
if ($search !== '') {
    $flowers_sql .= " AND (ch.flowerName LIKE ? OR u.name LIKE ? OR u.address LIKE ?)";
}

$stmt2 = $conn->prepare($flowers_sql);
if ($search !== '') {
    $stmt2->bind_param("isss", $owner_id, $search_param, $search_param, $search_param);
} else {
    $stmt2->bind_param("i", $owner_id);
}
$stmt2->execute();
$flowers_result = $stmt2->get_result();

// Pagination for flowers
$flowers_per_page = 5;
$flower_page = isset($_GET['flower_page']) ? max(1, intval($_GET['flower_page'])) : 1;
$flower_offset = ($flower_page - 1) * $flowers_per_page;

// Total flower pages
$flowers_array = [];
while ($f = $flowers_result->fetch_assoc()) $flowers_array[] = $f;
$total_flowers = count($flowers_array);
$total_flower_pages = ceil($total_flowers / $flowers_per_page);
$flowers_array = array_slice($flowers_array, $flower_offset, $flowers_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ratings & Feedbacks - <?= htmlspecialchars($shopName) ?></title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }
body { background:#1a0026; color:white; min-height:100vh; }
header { position: fixed; top:0; left:0; width:100%; background: #11001a; padding:12px 30px; display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid #660066; z-index:1000; }
h2{ margin-top:80px; margin-bottom:20px; text-align:center; color:white; }
.logo { display:flex; align-items:center; gap:12px; }
.logo img { height:55px; border-radius:8px; }
.logo-text { display:flex; flex-direction:column; line-height:1.2; }
.logo-text span:first-child { font-size:1.6rem; font-weight:700; color:#a81ea8ff; letter-spacing:1px; }
.tagline { font-size:0.8rem; font-weight:400; color:#ccc; margin-top:2px; }
.search-bar { display:flex; align-items:center; }
.search-bar input { padding:8px 12px; border:none; border-radius:8px 0 0 8px; outline:none; font-size:15px; width:220px; }
.search-bar button { background:#660066; color:white; font-size:15px; border:0.2px solid white; padding:7px 13px; border-radius:0 8px 8px 0; cursor:pointer; }
.search-bar button:hover { background:#a81ea8ff; }
main { margin-top:100px; padding:30px; max-width:1100px; margin:auto; }
.flower-section { margin-bottom:30px; padding:20px; background:#2a0038; border-radius:12px; border:1px solid #660066; }
.flower-section h3 { color:#fff; margin-bottom:10px; font-size:1.5rem; }
.table-container { max-height:250px; overflow-y:auto; border:1px solid #660066; border-radius:12px; background:#1a0026; padding:5px; }
.table-container::-webkit-scrollbar { width:8px; }
.table-container::-webkit-scrollbar-thumb { background:#660066; border-radius:4px; }
.table-container::-webkit-scrollbar-track { background:#2a0038; }
table { width:100%; border-collapse:collapse; }
thead { background:#660066; color:white; position:sticky; top:0; }
th, td { padding:12px; border-bottom:1px solid #660066; font-size:0.95rem; text-align:left; }
tr:nth-child(even) { background: rgba(255,255,255,0.05); }
tr:hover { background: rgba(255,102,204,0.1); transition:0.3s; }
.rating { color:#ff9800; font-weight:bold; }
.total-sold { margin-top:10px; font-size:1rem; color:#fff; font-weight:600; margin-bottom:8px; }
.pagination { margin-top:10px; text-align:center; }
.pagination a { color:white; padding:6px 12px; margin:3px; border:1px solid #660066; border-radius:6px; text-decoration:none; }
.pagination a.active { background:#a81ea8; }
.pagination a:hover { background:#660066; }
@media (max-width:768px) { .search-bar input { width:150px; } th, td { font-size:0.85rem; padding:8px; } .flower-section h3 { font-size:1.2rem; } }
@media (max-width:768px) { header { flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 15px 20px; gap: 10px; } .logo { flex-direction: column; align-items: center; text-align: center; } .logo-text span:first-child { font-size: 1.8rem; } .tagline { font-size: 0.9rem; } .search-bar { width: 100%; justify-content: center; margin: 10px 0 0 0 ; } .search-bar input { width: 70%; max-width: 260px; } h2{ margin-top:200px; margin-bottom:20px; text-align:center; color:white; } }
@media (max-width:480px) { .search-bar input { width: 80%; } }
</style>
</head>
<body>

<header>
  <div class="logo">
    <img src="Images/PetaLink_logo.png" alt="PetaLink Logo" />
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
  <form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Search flowers, customers or addresses..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit"><i class="fas fa-search"></i></button>
  </form>
</header>

<main>
<h2>Ratings & Feedbacks for <?= htmlspecialchars($shopName) ?></h2>

<?php
if (count($flowers_array) > 0) {
    foreach ($flowers_array as $flower) {
        $flowerName = $flower['flowerName'];

        // Average rating
        $rating_sql = "
            SELECT COUNT(*) as total_reviews, SUM(rating) as total_points
            FROM checkout_history
            WHERE flowerName = ? AND owner_id = ?
        ";
        $stmt3 = $conn->prepare($rating_sql);
        $stmt3->bind_param("si", $flowerName, $owner_id);
        $stmt3->execute();
        $rating_result = $stmt3->get_result();
        $rating_data = $rating_result->fetch_assoc();
        $total_reviews = $rating_data['total_reviews'];
        $total_points = $rating_data['total_points'] ?? 0;

        // Total pieces sold
        $sold_sql = "
            SELECT SUM(quantity) AS total_sold
            FROM checkout_history
            WHERE flowerName = ? AND owner_id = ?
        ";
        $stmtSold = $conn->prepare($sold_sql);
        $stmtSold->bind_param("si", $flowerName, $owner_id);
        $stmtSold->execute();
        $sold_result = $stmtSold->get_result();
        $sold_data = $sold_result->fetch_assoc();
        $total_sold = $sold_data['total_sold'] ?: 0;

        // Feedbacks
        $feedback_sql = "
            SELECT ch.rating, ch.feedback, u.name, u.address, ch.purchase_date
            FROM checkout_history ch
            JOIN users u ON ch.user_id = u.id
            WHERE ch.flowerName = ? AND ch.owner_id = ? AND ch.feedback IS NOT NULL
        ";
        if ($search !== '') {
            $feedback_sql .= " AND (u.name LIKE ? OR u.address LIKE ? OR ch.flowerName LIKE ?) ";
        }
        $feedback_sql .= " ORDER BY ch.purchase_date DESC";

        $stmt4 = $conn->prepare($feedback_sql);
        if ($search !== '') {
            $stmt4->bind_param("sisss", $flowerName, $owner_id, $search_param, $search_param, $search_param);
        } else {
            $stmt4->bind_param("si", $flowerName, $owner_id);
        }
        $stmt4->execute();
        $feedback_result = $stmt4->get_result();

        // Pagination for feedbacks
        $feedback_per_page = 10;
        $feedback_page = isset($_GET['feedback_page_' . md5($flowerName)]) ? max(1,intval($_GET['feedback_page_' . md5($flowerName)])) : 1;
        $feedback_offset = ($feedback_page - 1) * $feedback_per_page;
        $feedbacks_array = [];
        while($fb = $feedback_result->fetch_assoc()) $feedbacks_array[] = $fb;
        $total_feedbacks = count($feedbacks_array);
        $total_feedback_pages = ceil($total_feedbacks / $feedback_per_page);
        $feedbacks_array = array_slice($feedbacks_array, $feedback_offset, $feedback_per_page);

        echo "<div class='flower-section'>";
        echo "<h3>$flowerName</h3>";
        if ($total_reviews > 0) {
            // Average rating display optional
        } else {
            echo "<p>No ratings yet</p>";
        }
        echo "<p class='total-sold'> Total Pieces Sold: $total_sold</p>";
        echo "<div class='table-container'><table>";
        echo "<thead><tr><th>Customer</th><th>Address</th><th>Rating</th><th>Feedback</th><th>Date</th></tr></thead><tbody>";

        if (count($feedbacks_array) > 0) {
            foreach ($feedbacks_array as $fb) {
                echo "<tr>
                        <td>" . htmlspecialchars($fb['name']) . "</td>
                        <td>" . htmlspecialchars($fb['address']) . "</td>
                        <td class='rating'>⭐ " . $fb['rating'] . "/5</td>
                        <td>" . htmlspecialchars($fb['feedback']) . "</td>
                        <td>" . $fb['purchase_date'] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No feedback available</td></tr>";
        }

        echo "</tbody></table></div>";

        // Feedback pagination links
        if ($total_feedback_pages > 1) {
            echo "<div class='pagination'>";
            for ($fp = 1; $fp <= $total_feedback_pages; $fp++) {
                $active = $fp == $feedback_page ? "active" : "";
                echo "<a class='$active' href='?flower_page=$flower_page&feedback_page_" . md5($flowerName) . "=$fp&search=" . urlencode($search) . "'>$fp</a>";
            }
            echo "</div>";
        }

        echo "</div>"; // flower-section
    }

    // Flower pagination links
    if ($total_flower_pages > 1) {
        echo "<div class='pagination' style='text-align:center; margin-top:20px;'>";
        for ($fp = 1; $fp <= $total_flower_pages; $fp++) {
            $active = $fp == $flower_page ? "active" : "";
            echo "<a class='$active' href='?flower_page=$fp&search=" . urlencode($search) . "'>$fp</a>";
        }
        echo "</div>";
    }

} else {
    echo "<p style='text-align:center; color:#ccc;'>No feedbacks found for your shop yet.</p>";
}
$conn->close();
?>
</main>
</body>
</html>
