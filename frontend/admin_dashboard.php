<?php
//Auth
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
// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) { die("Database connection failed: " . $conn->connect_error); }
// Database Connection
include '../backend/DBconnection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
body { height:100vh; background:#1a0026; color:white; overflow:hidden; }

/* Loading Screen */
#loading {
  position:fixed;
  top:0; left:0;
  width:100%; height:100%;
  background:#1a0026;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  color:#ff66cc;
  font-size:20px;
  z-index:9999;
}
#loading i {
  font-size:40px;
  margin-bottom:15px;
  animation: spin 1.2s linear infinite;
}
@keyframes spin {
  from { transform:rotate(0deg); }
  to { transform:rotate(360deg); }
}

/* Main Layout */
.main {
  display:flex;
  flex-direction:column;
  height:100vh;
  overflow:hidden;
}

/* Header */
.header {
  display:flex;
  align-items:center;
  justify-content:space-between;
  background:#11001a;
  border-bottom:2px solid #660066;
  padding:10px 20px;
}
.header-left {
  display:flex;
  align-items:center;
  gap:12px;
}

.header-right input {
  padding:10px 12px;
  background:#1a0026;
  border:1px solid #660066;
  border-radius:8px;
  color:white;
  outline:none;
  width:250px;
}

.header-left img {
  height:60px;
  border-radius:10px;
}
.logo-text {
  display:flex;
  flex-direction:column;
  line-height:1.2;
}
.logo-text span:first-child {
  font-size:1.4rem;
  font-weight:700;
  color:#a81ea8ff;
  letter-spacing:1px;
}
.tagline {
  font-size:0.8rem;
  font-weight:400;
  color:#ccc;
  letter-spacing:0.5px;
  margin-top:2px;
}

/* Container */
.container {
  padding:20px;
  flex-grow:1;
  overflow-y:auto;
}

/* Stats Cards */
.stats {
  display:flex;
  flex-wrap:wrap;
  gap:20px;
  margin-bottom:20px;
}
.card {
  flex:1 1 250px;
  background:#2a0038;
  border:1px solid #660066;
  border-radius:12px;
  text-align:center;
  padding:20px;
  box-shadow:0 8px 24px rgba(0,0,0,0.3);
  transition:0.3s;
}
.card:hover { transform:scale(1.03); border-color:#ff66cc; }
.card h2 { color:#25d66f; font-size:28px; margin-bottom:6px; }
.card p { color:#ccc; font-size:14px; }

/* Table */
.table-container {
  background:#2a0038;
  border:1px solid #660066;
  border-radius:12px;
  overflow:auto;
  box-shadow:0 8px 24px rgba(0,0,0,0.3);
}
table {
  width:100%;
  border-collapse:collapse;
  min-width:800px;
}
th, td {
  padding:12px;
  text-align:center;
  border-bottom:1px solid #660066;
}
th {
  background:#11001a;
  color:#fff;
  position:sticky;
  top:0;
  z-index:1;
}
tr:hover { background:#3a004e; }



/* Responsive */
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

.pagination {
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:20px;
}
.pagination button {
    background:#11001a;
    border:1px solid #660066;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}
.pagination button.active {
    background:#a81ea8;
    border-color:#ff66cc;
}
.pagination button:hover {
    background:#3a004e;
}

/* keep the rest of your CSS */
</style>
</head>

<body>

<!-- Loading Screen -->
<div id="loading">
  <i class="fas fa-spinner"></i>
  Loading dashboard...
</div>

<div class="main">

  <div class="header">
    <div class="header-left">
      <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
      <div class="logo-text">
        <span>PETALINK</span>
        <span class="tagline">Powered by petals, driven by links</span>
      </div>
    </div>

    <div class="header-right">
      <input type="text" id="searchInput" placeholder="Search users...">
    </div>
  </div>

  <div class="container">

    <div class="stats">
      <div class="card"><h2 id="userCount">0</h2><p>Total Users</p></div>
      <div class="card"><h2 id="ownerCount">0</h2><p>Shop Owners</p></div>
      <div class="card"><h2 id="customerCount">0</h2><p>Customers</p></div>
    </div>

    <h1>Admin Dashboard</h1>

    <div class="table-container">
      <table id="usersTable">
        <thead>
          <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Contact</th><th>Address</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>

    <!-- PAGINATION -->
    <div id="pagination" class="pagination"></div>

  </div>
</div>

<script>
let allUsers = [];
let filteredUsers = [];
let currentPage = 1;
const limit = 5;

/* FETCHING DATA */
Promise.all([
  fetch('../backend/admin_stats.php').then(res => res.json()),
  fetch('../backend/fetch_users.php').then(res => res.json())
])
.then(([stats, users]) => {

  if (stats.success) {
    document.getElementById('userCount').textContent = stats.users;
    document.getElementById('ownerCount').textContent = stats.owners;
    document.getElementById('customerCount').textContent = stats.customer;
  }

  allUsers = users;
  filteredUsers = users;

  renderPagination();
  renderUsers();

  document.getElementById('loading').style.display = 'none';
});


/* RENDER USERS WITH PAGINATION */
function renderUsers() {
  const tbody = document.querySelector('#usersTable tbody');
  tbody.innerHTML = '';

  const start = (currentPage - 1) * limit;
  const end   = start + limit;

  const pageUsers = filteredUsers.slice(start, end);

  pageUsers.forEach(user => {
    tbody.innerHTML += `
      <tr>
        <td>${user.id}</td>
        <td>${user.name}</td>
        <td>${user.email}</td>
        <td>${user.role}</td>
        <td>${user.contact_number}</td>
        <td>${user.address}</td>
      </tr>
    `;
  });
}


/* PAGINATION BUTTONS */
function renderPagination() {
  const pagination = document.getElementById('pagination');
  pagination.innerHTML = '';

  const totalPages = Math.ceil(filteredUsers.length / limit);

  if (totalPages <= 1) return;

  // PREVIOUS BUTTON
  const prevBtn = document.createElement('button');
  prevBtn.textContent = "Prev";
  prevBtn.disabled = currentPage === 1;
  prevBtn.onclick = () => { currentPage--; renderUsers(); renderPagination(); };
  pagination.appendChild(prevBtn);

  // NUMBER BUTTONS
  for (let i = 1; i <= totalPages; i++) {
    const btn = document.createElement('button');
    btn.textContent = i;
    if (i === currentPage) btn.classList.add("active");
    btn.onclick = () => { currentPage = i; renderUsers(); renderPagination(); };
    pagination.appendChild(btn);
  }

  // NEXT BUTTON
  const nextBtn = document.createElement('button');
  nextBtn.textContent = "Next";
  nextBtn.disabled = currentPage === totalPages;
  nextBtn.onclick = () => { currentPage++; renderUsers(); renderPagination(); };
  pagination.appendChild(nextBtn);
}


/* SEARCH WITH PAGINATION */
document.getElementById('searchInput').addEventListener('input', () => {
  const search = document.getElementById('searchInput').value.toLowerCase();

  filteredUsers = allUsers.filter(user =>
    user.name.toLowerCase().includes(search) ||
    user.email.toLowerCase().includes(search) ||
    user.role.toLowerCase().includes(search) ||
    user.contact_number.toLowerCase().includes(search) ||
    user.address.toLowerCase().includes(search)
  );

  currentPage = 1; // reset to page 1 after search
  renderPagination();
  renderUsers();
});
</script>

</body>
</html>
