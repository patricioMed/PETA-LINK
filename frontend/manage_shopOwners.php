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
            *{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
            body{height:100vh;display:flex;justify-content:center;align-items:center;background:radial-gradient(circle at top left,#1a0026,#11001a);color:white;overflow:hidden;}
            .modal{background:rgba(42,0,56,0.9);border:1px solid #a81ea8;border-radius:16px;padding:40px 60px;text-align:center;box-shadow:0 0 25px rgba(168,30,168,0.5);backdrop-filter:blur(15px);max-width:420px;animation:fadeIn 0.5s ease;}
            .modal img{height:80px;margin-bottom:20px;border-radius:10px;}
            .modal h2{color:#ff66cc;font-size:1.6rem;margin-bottom:10px;}
            .modal p{color:#ddd;font-size:1rem;margin-bottom:30px;}
            .modal button{background:#25d66f;border:none;padding:12px 32px;color:white;border-radius:8px;font-weight:600;font-size:1rem;cursor:pointer;transition:0.3s;}
            .modal button:hover{background:#2ecc71;transform:scale(1.05);}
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
    </html>';
    exit();
}

// Database connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) { die("DB Connection failed: " . $conn->connect_error); }
 include '../backend/DBconnection.php';
 
// Handle Delete
if (isset($_GET['delete'])) {
    $owner_id = intval($_GET['delete']);
    $result = $conn->query("SELECT user_id FROM flowershopowners WHERE owner_id = $owner_id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_id = intval($row['user_id']);
        $conn->query("DELETE FROM flowershopowners WHERE owner_id = $owner_id");
        $conn->query("DELETE FROM users WHERE id = $user_id");
    }
    header("Location: manage_shopOwners.php");
    exit;
}

// Fetch all shop owners for client-side pagination
$result = $conn->query("SELECT owner_id, name, email, contact_number, shop_name, status, address, latitude, longitude FROM flowershopowners ORDER BY owner_id DESC");
$owners = [];
while ($row = $result->fetch_assoc()) {
    $owners[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Shop Owners</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{background:#1a0026;color:white;display:flex;flex-direction:column;height:100vh;overflow:hidden;}
.header{display:flex;justify-content:space-between;align-items:center;background:#11001a;border-bottom:2px solid #660066;padding:10px 20px;}
.header-left{display:flex;align-items:center;gap:12px;}
.header-left img{height:60px;border-radius:10px;}
.logo-text{display:flex;flex-direction:column;line-height:1.2;}
.logo-text span:first-child{font-size:1.4rem;font-weight:700;color:#a81ea8ff;letter-spacing:1px;}
.tagline{font-size:0.8rem;color:#ccc;letter-spacing:0.5px;}
.header-right input{padding:10px 12px;background:#1a0026;border:1px solid #660066;border-radius:8px;color:white;outline:none;width:250px;}
.container{padding:20px;flex-grow:1;overflow-y:auto;}
.table-container{background:#2a0038;border:1px solid #660066;border-radius:12px;overflow:auto;box-shadow:0 8px 24px rgba(0,0,0,0.3);}
table{width:100%;border-collapse:collapse;min-width:900px;}
th, td{padding:12px;text-align:center;border-bottom:1px solid #660066;}
th{background:#11001a;color:#fff;position:sticky;top:0;z-index:1;}
tr:hover{background:#3a004e;}
.actions button, .actions a{padding:6px 12px;border-radius:6px;border:none;color:white;cursor:pointer;font-weight:500;transition:0.3s;text-decoration:none;}
.edit{background:#25d66f;}
.delete{background:#e74c3c;}
.edit:hover{background:#2ecc71;transform:scale(1.05);}
.delete:hover{background:#c0392b;transform:scale(1.05);}
.modal{display:none;position:fixed;z-index:999;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,0.5);justify-content:center;align-items:center;}
.modal-content{background:#2a0038;border:1px solid #660066;border-radius:12px;padding:25px;text-align:center;color:white;box-shadow:0 8px 24px rgba(0,0,0,0.3);}
.modal-buttons{display:flex;justify-content:center;gap:15px;margin-top:20px;}
.confirm-btn, .cancel-btn{border:none;padding:8px 16px;border-radius:5px;cursor:pointer;color:white;}
.confirm-btn{background:#25d66f;}
.cancel-btn{background:#e74c3c;}
.pagination{display:flex;justify-content:center;gap:8px;margin-top:15px;}
.pagination button{background:#11001a;border:1px solid #660066;color:white;padding:6px 12px;border-radius:6px;cursor:pointer;transition:0.3s;}
.pagination button.active{background:#a81ea8;border-color:#ff66cc;}
.pagination button:hover{background:#3a004e;}
@media(max-width:900px){
  .header{flex-direction:column; align-items:flex-start; gap:10px;}
  .header-right input{width:100%;}
  /* Center header like ownerCategory_anniversary.php */
.header {
    display: flex;
    flex-direction: column; /* stack logo and search bar */
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 15px 20px;
    gap: 10px;
}

/* Logo section centered */
.header-left {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 8px;
}

/* Logo text styling */
.logo-text span:first-child {
    font-size: 1.6rem;
}

.tagline {
    font-size: 0.9rem;
}

/* Search bar centered below logo */
.header-right {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-top: 10px;
}

.header-right input {
    width: 70%;
    max-width: 260px;
}

}
</style>
</head>
<body>

<div class="header">
  <div class="header-left">
    <img src="Images/finalLogo_real.png" alt="PetaLink Logo">
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
  <div class="header-right">
    <input type="text" id="searchInput" placeholder="Search owners...">
  </div>
</div>

<div class="container">
  <h1 style="margin-bottom:15px;color:#a81ea8ff;">Manage Shop Owners</h1>
  <div class="table-container">
    <table id="ownersTable">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Shop Name</th><th>Status</th><th>Address</th><th>Latitude</th><th>Longitude</th><th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
  <div id="pagination" class="pagination"></div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3>Are you sure you want to delete this shop owner?</h3>
    <div class="modal-buttons">
      <button class="confirm-btn" id="confirmDelete">Confirm</button>
      <button class="cancel-btn" onclick="closeModal()">Cancel</button>
    </div>
  </div>
</div>

<script>
const ownersData = <?= json_encode($owners) ?>;
let filteredOwners = [...ownersData];
const limit = 5;
let currentPage = 1;

const tbody = document.querySelector("#ownersTable tbody");
const paginationDiv = document.getElementById("pagination");

function renderTable() {
  tbody.innerHTML = "";
  const start = (currentPage-1)*limit;
  const end = start + limit;
  const pageOwners = filteredOwners.slice(start,end);
  pageOwners.forEach(owner=>{
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${owner.owner_id}</td>
      <td>${owner.name}</td>
      <td>${owner.email}</td>
      <td>${owner.contact_number}</td>
      <td>${owner.shop_name}</td>
      <td>${owner.status}</td>
      <td>${owner.address}</td>
      <td>${owner.latitude}</td>
      <td>${owner.longitude}</td>
      <td class="actions">
        <a class="edit" href="edit_shopOwner.php?id=${owner.owner_id}">Edit</a>
        <button class="delete" onclick="openDeleteModal(${owner.owner_id})">Delete</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
  renderPagination();
}

function renderPagination() {
  paginationDiv.innerHTML = "";
  const totalPages = Math.ceil(filteredOwners.length/limit);
  if(totalPages <= 1) return;
  
  const prevBtn = document.createElement("button");
  prevBtn.textContent = "Prev";
  prevBtn.disabled = currentPage===1;
  prevBtn.onclick = ()=>{ currentPage--; renderTable(); };
  paginationDiv.appendChild(prevBtn);
  
  for(let i=1;i<=totalPages;i++){
    const btn = document.createElement("button");
    btn.textContent = i;
    if(i===currentPage) btn.classList.add("active");
    btn.onclick = ()=>{ currentPage=i; renderTable(); };
    paginationDiv.appendChild(btn);
  }
  
  const nextBtn = document.createElement("button");
  nextBtn.textContent = "Next";
  nextBtn.disabled = currentPage===totalPages;
  nextBtn.onclick = ()=>{ currentPage++; renderTable(); };
  paginationDiv.appendChild(nextBtn);
}

document.getElementById("searchInput").addEventListener("input", function(){
  const query = this.value.toLowerCase();
  filteredOwners = ownersData.filter(owner=>
    owner.name.toLowerCase().includes(query) ||
    owner.email.toLowerCase().includes(query) ||
    owner.contact_number.toLowerCase().includes(query) ||
    owner.shop_name.toLowerCase().includes(query) ||
    owner.status.toLowerCase().includes(query) ||
    owner.address.toLowerCase().includes(query)
  );
  currentPage=1;
  renderTable();
});

let deleteId = null;
const modal = document.getElementById("deleteModal");
const confirmBtn = document.getElementById("confirmDelete");

function openDeleteModal(id){ deleteId=id; modal.style.display="flex"; }
function closeModal(){ deleteId=null; modal.style.display="none"; }

confirmBtn.addEventListener("click",()=>{
  if(deleteId) window.location.href="manage_shopOwners.php?delete="+deleteId;
});

window.onclick = function(event){
  if(event.target === modal) closeModal();
};

// Initial render
renderTable();
</script>

</body>
</html>

<?php $conn->close(); ?>
