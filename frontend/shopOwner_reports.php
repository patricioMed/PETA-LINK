<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    echo '
    <!DOCTYPE html>
    <html lang="en"><head><meta charset="UTF-8">
    <title>401 Unauthorized</title>
    <link rel="icon" type="image/png" href="Images/finalLogo_real.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body{margin:0;display:flex;justify-content:center;align-items:center;height:100vh;background:#11001a;color:white;font-family:Poppins}
        .modal{background:rgba(42,0,56,.9);border:1px solid #a81ea8;padding:40px 60px;border-radius:16px;text-align:center;box-shadow:0 0 25px rgba(168,30,168,.5)}
        img{height:80px;margin-bottom:20px}
        h2{color:#ff66cc}
        button{margin-top:20px;background:#25d66f;border:none;padding:12px 32px;color:white;border-radius:8px;cursor:pointer}
        button:hover{background:#2ecc71}
    </style></head><body>
    <div class="modal">
        <img src="../frontend/Images/finalLogo_real.png" alt="PetaLink Logo">
        <h2>401 🔐 Unauthorized</h2>
        <p>Needs login before accessing</p>
        <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
    </div></body></html>'; 
    exit();
}

$user_id = $_SESSION['user_id'];
// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
include '../backend/DBconnection.php';

$ownerStmt = $conn->prepare("SELECT owner_id, shop_name FROM flowershopowners WHERE user_id=?");
$ownerStmt->bind_param("i", $user_id);
$ownerStmt->execute();
$res = $ownerStmt->get_result();
if (!$row = $res->fetch_assoc()) { echo "Not a shop owner"; exit(); }
$owner_id = $row['owner_id']; 
$shop_name = $row['shop_name'];

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filterType = $_GET['filterType'] ?? 'All';
$filterValue = $_GET['filterValue'] ?? '';

$where = "WHERE owner_id = ?";
$params = [$owner_id];
$types = "i";

if (!empty($search)) {
    $where .= " AND flowerName LIKE ?";
    $params[] = "%$search%"; 
    $types .= "s";
}
if ($filterType === 'Date' && !empty($filterValue)) {
    $where .= " AND DATE(purchase_date)=?";
    $params[] = $filterValue; 
    $types .= "s";
} elseif ($filterType === 'Month' && !empty($filterValue)) {
    $where .= " AND MONTH(purchase_date)=?";
    $params[] = $filterValue; 
    $types .= "s";
} elseif ($filterType === 'Year' && !empty($filterValue)) {
    $where .= " AND YEAR(purchase_date)=?";
    $params[] = $filterValue; 
    $types .= "s";
}

$orderSql = "SELECT SUM(quantity) AS total_orders, SUM(total) AS total_sales FROM checkout_history $where";
$stmt = $conn->prepare($orderSql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$orderData = $stmt->get_result()->fetch_assoc();

$flowerSql = "SELECT COUNT(*) AS total_flowers FROM flowers WHERE owner_id=?";
$stmt = $conn->prepare($flowerSql);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$flowersData = $stmt->get_result()->fetch_assoc();

$perPage = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $perPage;

$topSql = "SELECT flowerName, SUM(quantity) AS sold_qty, SUM(total) AS total_earned, MAX(purchase_date) AS purchase_date
           FROM checkout_history $where GROUP BY flowerName ORDER BY sold_qty DESC LIMIT ?, ?";
$typesPage = $types . "ii";
$paramsPage = array_merge($params, [$offset, $perPage]);
$stmtTop = $conn->prepare($topSql);
$stmtTop->bind_param($typesPage, ...$paramsPage);
$stmtTop->execute();
$topRes = $stmtTop->get_result();

$totalRowsRes = $conn->prepare("SELECT COUNT(DISTINCT flowerName) AS total FROM checkout_history $where");
$totalRowsRes->bind_param($types, ...$params);
$totalRowsRes->execute();
$totalRows = $totalRowsRes->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);

$graphSql = "SELECT flowerName, SUM(quantity) AS sold_qty FROM checkout_history WHERE owner_id=? GROUP BY flowerName ORDER BY sold_qty DESC LIMIT 10";
$stmtGraph = $conn->prepare($graphSql);
$stmtGraph->bind_param("i", $owner_id);
$stmtGraph->execute();
$graphData = $stmtGraph->get_result();
$labels = []; $values = [];
while ($g = $graphData->fetch_assoc()) { 
    $labels[] = $g['flowerName']; 
    $values[] = $g['sold_qty']; 
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($shop_name) ?> - Reports</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif}
body{background:#1a0026;color:white;min-height:100vh}
header{
  position:fixed;top:0;left:0;width:100%;
  background:#11001a;padding:12px 30px;
  display:flex;align-items:center;justify-content:space-between;
  border-bottom:2px solid #660066;z-index:1000;
}
.logo{display:flex;align-items:center;gap:12px}
.logo img{height:55px;border-radius:8px}
.logo-text{display:flex;flex-direction:column;line-height:1.2}
.logo-text span:first-child{font-size:1.6rem;font-weight:700;color:#a81ea8;letter-spacing:1px}
.tagline{font-size:.8rem;font-weight:400;color:#ccc;letter-spacing:.5px;margin-top:2px}
.container{max-width:1200px;margin:120px auto 50px;padding:20px}
.card{background:#2a0038;border:1px solid #660066;border-radius:12px;padding:20px;margin-bottom:20px}
h2{color:#ff66cc;margin-bottom:10px;font-weight:600}
input,select,button{padding:8px 10px;border:none;border-radius:6px}
button{background:#660066;color:white;cursor:pointer}
button:hover{background:#a81ea8}
.ok-btn{margin-left:10px;background:#25d66f!important}
.ok-btn:hover{background:#2ecc71!important}
table{width:100%;border-collapse:collapse;text-align:center;color:white}
th,td{padding:10px;border-bottom:1px solid #660066}
th{background:#660066;position:sticky;top:0}
.pagination{margin-top:15px;text-align:center}
.pagination a{color:white;padding:6px 12px;margin:3px;border:1px solid #660066;border-radius:6px;text-decoration:none}
.pagination a.active{background:#a81ea8}
.pagination a:hover{background:#660066}
.table-search {
  margin-bottom:10px;
  text-align:right;
}
.table-search input {
  padding:8px 12px;
  border:none;
  border-radius:6px 0 0 6px;
  outline:none;
  width:250px;
}
.table-search button {
  border:none;
  border-radius:0 6px 6px 0;
  background:#660066;
  color:white;
  cursor:pointer;
}
.table-search button:hover {
  background:#ff66cc;
}

/* Make header stack on smaller screens */
@media (max-width: 768px) {
    header {
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 15px 20px;
        gap: 10px;
    }

    .logo {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .logo-text span:first-child {
        font-size: 1.8rem;
    }

    .tagline {
        font-size: 0.9rem;
    }

    /* Search bar moves below logo and centers */
    .search-bar {
        width: 100%;
        justify-content: center;
        margin: 10px 0 0 0 ;
    }

    .search-bar input {
        width: 70%;
        max-width: 260px;
    }
    .container{max-width:1200px;margin-top:240px;padding:20px}
  
}

/* Extra small devices */
@media (max-width: 480px) {
    .search-bar input {
        width: 80%;
    }

}
</style>
</head>
<body>

<header>
  <div class="logo">
    <img src="Images/PetaLink_logo.png" alt="PetaLink Logo">
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
   <p style="margin-left:300px;">Filter Date:</p>
  <form method="GET" class="search-bar">
    <select name="filterType" onchange="toggleDateInput(this.value)">
      <option <?= $filterType=='All'?'selected':'' ?>>All</option>
      <option <?= $filterType=='Date'?'selected':'' ?>>Date</option>
      <option <?= $filterType=='Month'?'selected':'' ?>>Month</option>
      <option <?= $filterType=='Year'?'selected':'' ?>>Year</option>
    </select>
    <input type="text" name="filterValue" id="filterValue" placeholder="Enter value" value="<?= htmlspecialchars($filterValue) ?>">
    <button type="submit"><i class="fas fa-search"></i></button>
    <!-- <button type="submit" class="ok-btn">OK</button> -->
  </form>
</header>

<div class="container">
  <div class="card">
    <h2>Summary</h2>
    <p>Total Orders: <?= number_format($orderData['total_orders'] ?: 0) ?></p>
    <p>Total Sales: ₱<?= number_format($orderData['total_sales'] ?: 0, 2) ?></p>
    <p>Total Flowers: <?= $flowersData['total_flowers'] ?: 0 ?></p>
  </div>

  <div class="card">
    <h2>Sales Overview</h2>
    <canvas id="salesChart"></canvas>
  </div>

  <div class="card">
    <h2>Sold Flowers</h2>
    <form method="GET" class="table-search">
      <input type="text" name="search" placeholder="Search flower..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>
    <table>
      <tr><th>#</th><th>Flower</th><th>Sold Quantity</th><th>Total Earned (₱)</th><th>Last Purchase Date</th></tr>
      <?php
      $i=1;
      while($r=$topRes->fetch_assoc()){
          echo "<tr>
                  <td>{$i}</td>
                  <td>".htmlspecialchars($r['flowerName'])."</td>
                  <td>{$r['sold_qty']}</td>
                  <td>₱".number_format($r['total_earned'],2)."</td>
                  <td>".htmlspecialchars(date('Y-m-d', strtotime($r['purchase_date'])))."</td>
                </tr>";
          $i++;
      }
      if($i==1) echo "<tr><td colspan='5'>No data available</td></tr>";
      ?>
    </table>
    <div class="pagination">
      <?php for($p=1;$p<=$totalPages;$p++): ?>
        <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&filterType=<?= $filterType ?>&filterValue=<?= urlencode($filterValue) ?>" class="<?= $p==$page?'active':'' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>

<script>
function toggleDateInput(val){
  const input=document.getElementById('filterValue');
  if(val==='Date'){input.type='date';}
  else if(val==='Month'){input.type='number';input.placeholder='Enter month (1-12)';}
  else if(val==='Year'){input.type='number';input.placeholder='Enter year';}
  else{input.type='text';input.placeholder='Enter value';}
}

const ctx=document.getElementById('salesChart');
new Chart(ctx,{type:'bar',data:{
  labels:<?= json_encode($labels) ?>,
  datasets:[{label:'Sold Quantity',data:<?= json_encode($values) ?>,backgroundColor:'#ff66cc'}]
},
options:{scales:{y:{beginAtZero:true}}}});
</script>

</body>
</html>
