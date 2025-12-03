<?php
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
            * { margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif; }
            body { height:100vh; display:flex; justify-content:center; align-items:center; background:radial-gradient(circle at top left, #1a0026, #11001a); color:white; overflow:hidden; }
            .modal { background: rgba(42,0,56,0.9); border:1px solid #a81ea8; border-radius:16px; padding:40px 60px; text-align:center; box-shadow:0 0 25px rgba(168,30,168,0.5); backdrop-filter: blur(15px); max-width:420px; animation:fadeIn 0.5s ease; }
            .modal img { height:80px; margin-bottom:20px; border-radius:10px; }
            .modal h2 { color:#ff66cc; font-size:1.6rem; margin-bottom:10px; }
            .modal p { color:#ddd; font-size:1rem; margin-bottom:30px; }
            .modal button { background:#25d66f; border:none; padding:12px 32px; color:white; border-radius:8px; font-weight:600; font-size:1rem; cursor:pointer; transition:0.3s; }
            .modal button:hover { background:#2ecc71; transform:scale(1.05); }
            @keyframes fadeIn { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        </style>
    </head>
    <body>
        <div class="modal">
            <img src="../frontend/Images/finalLogo_real.png" alt="PetaLink Logo">
            <h2>Access Denied</h2>
            <p>You don\'t have permission to access this page.<br>Please log in as an Admin to continue.</p>
            <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
        </div>
    </body>
    </html>
    ';
    exit();
}

// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) die("DB Connection failed: " . $conn->connect_error);
 include '../backend/DBconnection.php';

// Handle Approve/Reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verification_id'], $_POST['action'])) {
    $verification_id = intval($_POST['verification_id']);
    $status = $_POST['action'] === 'approve' ? 'approved' : 'rejected';

    $stmt = $conn->prepare("UPDATE verification SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $verification_id);
    if ($stmt->execute()) {
        $conn->query("
            UPDATE verification v
            JOIN flowershopowners f ON v.user_id = f.user_id
            SET v.owner_id = f.owner_id
            WHERE v.owner_id IS NULL AND v.id = $verification_id
        ");

        $stmt2 = $conn->prepare("
            UPDATE flowershopowners f
            JOIN verification v ON v.owner_id = f.owner_id
            SET f.status = ?
            WHERE v.id = ?
        ");
        $stmt2->bind_param("si", $status, $verification_id);
        $stmt2->execute();
        $stmt2->close();
    }
    $stmt->close();
}

// Fetch all verifications
$sql = "
    SELECT v.*, u.name, u.email, f.owner_id, f.status AS owner_status, f.shop_name
    FROM verification v
    JOIN users u ON v.user_id = u.id
    LEFT JOIN flowershopowners f 
        ON f.owner_id = v.owner_id OR f.user_id = v.user_id
    ORDER BY v.submitted_at DESC
";
$result = $conn->query($sql);

// Convert to array for JS pagination
$verifications = [];
while($row = $result->fetch_assoc()) { $verifications[] = $row; }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Owner Verification</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{background:#1a0026;color:white;min-height:100vh;overflow:hidden;}
.header{display:flex;align-items:center;justify-content:space-between;background:#11001a;border-bottom:2px solid #660066;padding:10px 20px;}
.header-left{display:flex;align-items:center;gap:12px;}
.header-left img{height:60px;border-radius:10px;}
.logo-text{display:flex;flex-direction:column;line-height:1.2;}
.logo-text span:first-child{font-size:1.4rem;font-weight:700;color:#a81ea8ff;letter-spacing:1px;}
.tagline{font-size:0.8rem;color:#ccc;margin-top:2px;}
.header-right input{padding:10px 12px;background:#1a0026;border:1px solid #660066;border-radius:8px;color:white;outline:none;width:250px;}
.container{padding:20px;overflow-y:auto;height:calc(100vh - 80px);}
.table-container{background:#2a0038;border:1px solid #660066;border-radius:12px;overflow:auto;box-shadow:0 8px 24px rgba(0,0,0,0.3);}
table{width:100%;border-collapse:collapse;min-width:1000px;}
th,td{padding:12px;text-align:center;border-bottom:1px solid #660066;}
th{background:#11001a;color:#fff;position:sticky;top:0;z-index:1;}
tr:hover{background:#3a004e;}
.action-btn{padding:6px 12px;border-radius:6px;border:none;color:white;cursor:pointer;font-weight:500;transition:0.3s;}
.approve{background:#25d66f;}
.reject{background:#e74c3c;}
.approve:hover{background:#2ecc71;transform:scale(1.05);}
.reject:hover{background:#c0392b;transform:scale(1.05);}
.pagination{display:flex;justify-content:center;gap:10px;margin-top:20px;}
.pagination button{background:#11001a;border:1px solid #660066;color:white;padding:8px 14px;border-radius:8px;cursor:pointer;transition:0.3s;}
.pagination button.active{background:#a81ea8;border-color:#ff66cc;}
.pagination button:hover{background:#3a004e;}
.modal,.status-modal{position:fixed;top:0;left:0;width:100%;height:100%;display:none;justify-content:center;align-items:center;background:rgba(0,0,0,0.6);z-index:1000;}
.modal-content{background:#2a0038;border:1px solid #660066;border-radius:12px;padding:30px 40px;text-align:center;box-shadow:0 0 15px rgba(255,102,204,0.5);}
.modal-content h2{color:#a81ea8ff;margin-bottom:10px;}
.modal-content p{margin-bottom:20px;color:#eee;}
.modal-content button{margin:5px 8px;padding:10px 20px;border:none;border-radius:8px;font-weight:600;cursor:pointer;transition:0.3s;}
.btn-yes{background:#25d66f;color:white;}
.btn-no{background:#e74c3c;color:white;}
.btn-yes:hover{background:#2ecc71;}
.btn-no:hover{background:#c0392b;}
.status-modal .modal-content h2{color:#25d66f;margin-bottom:10px;}
.status-modal .modal-content button{background:#25d66f;color:white;border:none;padding:10px 20px;border-radius:8px;font-weight:600;margin-top:10px;cursor:pointer;}
.status-modal .modal-content button:hover{background:#2ecc71;}
@media(max-width:900px){.header{flex-direction:column;align-items:center;text-align:center;gap:10px;}.header-left{flex-direction:column;align-items:center;text-align:center;gap:8px;}.logo-text span:first-child{font-size:1.6rem;}.tagline{font-size:0.9rem;}.header-right{width:100%;display:flex;justify-content:center;margin-top:10px;}.header-right input{width:70%;max-width:260px;}}
</style>
</head>
<body>

<div class="header">
  <div class="header-left">
    <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
  <div class="header-right">
    <input type="text" id="searchInput" placeholder="Search verification...">
  </div>
</div>

<div class="container">
  <h1 style="margin-bottom:15px;color:#a81ea8ff;">Owner Verification</h1>
  <div class="table-container">
    <table id="verificationTable">
      <thead>
        <tr>
          <th>User</th><th>Email</th><th>Shop Name</th><th>Barangay Clearance</th><th>Business Permit</th><th>SSS/PhilHealth/Pag-IBIG</th><th>Status</th><th>Action</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
  <div id="pagination" class="pagination"></div>
</div>

<div id="confirmModal" class="modal">
  <div class="modal-content">
    <h2 id="modalTitle">Confirm Action</h2>
    <p id="modalMessage"></p>
    <form method="POST" id="confirmForm">
      <input type="hidden" name="verification_id" id="verificationId">
      <input type="hidden" name="action" id="actionType">
      <button type="submit" class="btn-yes">Yes</button>
      <button type="button" class="btn-no" onclick="closeModal()">No</button>
    </form>
  </div>
</div>

<script>
const verifications = <?php echo json_encode($verifications); ?>;
let filteredVerifications = [...verifications];
let currentPage = 1;
const limit = 5;

function renderTable(){
    const tbody = document.querySelector('#verificationTable tbody');
    tbody.innerHTML = '';
    const start = (currentPage-1)*limit;
    const end = start+limit;
    filteredVerifications.slice(start,end).forEach(row=>{
        tbody.innerHTML += `<tr>
          <td>${row.name}</td>
          <td>${row.email}</td>
          <td>${row.shop_name??'-'}</td>
          <td>${row.barangay_clearance?`<a href='${row.barangay_clearance}' target='_blank' style='color:white;'>View</a>`:''}</td>
          <td>${row.business_permit?`<a href='${row.business_permit}' target='_blank' style='color:white;'>View</a>`:''}</td>
          <td>${row.sss_philhealth_pagibig?`<a href='${row.sss_philhealth_pagibig}' target='_blank' style='color:white;'>View</a>`:''}</td>
          <td style="color:${row.status=='approved'?'#25d66f':(row.status=='rejected'?'#e74c3c':'#ffcc00')}">${row.status.charAt(0).toUpperCase()+row.status.slice(1)}</td>
          <td>${row.status=='pending'?`<button class="action-btn approve" onclick="showModal(${row.id},'approve')">Approve</button> <button class="action-btn reject" onclick="showModal(${row.id},'reject')">Reject</button>`:'-'}</td>
        </tr>`;
    });
    renderPagination();
}

function renderPagination(){
    const pagination = document.getElementById('pagination');
    pagination.innerHTML='';
    const totalPages = Math.ceil(filteredVerifications.length/limit);
    if(totalPages<=1) return;
    const prev = document.createElement('button');
    prev.textContent='Prev';
    prev.disabled = currentPage===1;
    prev.onclick = ()=>{currentPage--; renderTable();};
    pagination.appendChild(prev);
    for(let i=1;i<=totalPages;i++){
        const btn = document.createElement('button');
        btn.textContent=i;
        if(i===currentPage) btn.classList.add('active');
        btn.onclick=()=>{currentPage=i; renderTable();};
        pagination.appendChild(btn);
    }
    const next = document.createElement('button');
    next.textContent='Next';
    next.disabled = currentPage===totalPages;
    next.onclick = ()=>{currentPage++; renderTable();};
    pagination.appendChild(next);
}

document.getElementById('searchInput').addEventListener('input',function(){
    const q=this.value.toLowerCase();
    filteredVerifications = verifications.filter(v=>Object.values(v).some(val=>val&&val.toString().toLowerCase().includes(q)));
    currentPage=1;
    renderTable();
});

function showModal(id,action){
  document.getElementById('confirmModal').style.display='flex';
  document.getElementById('verificationId').value=id;
  document.getElementById('actionType').value=action;
  document.getElementById('modalTitle').innerText=action==='approve'?'Approve Verification?':'Reject Verification?';
  document.getElementById('modalMessage').innerText=action==='approve'?'Are you sure you want to approve this owner verification?':'Are you sure you want to reject this owner verification?';
}
function closeModal(){document.getElementById('confirmModal').style.display='none';}

// Initial render
renderTable();
</script>

</body>
</html>
<?php $conn->close(); ?>
