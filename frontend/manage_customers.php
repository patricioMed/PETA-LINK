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
            * {margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
            body {height:100vh;display:flex;justify-content:center;align-items:center;background:radial-gradient(circle at top left,#1a0026,#11001a);color:white;overflow:hidden;}
            .modal{background:rgba(42,0,56,0.9);border:1px solid #a81ea8;border-radius:16px;padding:40px 60px;text-align:center;box-shadow:0 0 25px rgba(168,30,168,0.5);backdrop-filter:blur(15px);max-width:420px;animation:fadeIn 0.5s ease;}
            .modal img{height:80px;margin-bottom:20px;border-radius:10px;}
            .modal h2{color:#ff66cc;font-size:1.6rem;margin-bottom:10px;}
            .modal p{color:#ddd;font-size:1rem;margin-bottom:30px;}
            .modal button{background:#25d66f;border:none;padding:12px 32px;color:white;border-radius:8px;font-weight:600;font-size:1rem;cursor:pointer;transition:0.3s;}
            .modal button:hover{background:#2ecc71;transform:scale(1.05);}
            @keyframes fadeIn {from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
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

// Database connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("DB Connection failed: " . $conn->connect_error);
// }
 include '../backend/DBconnection.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $user_id");
    header("Location: manage_customers.php");
    exit;
}

// Fetch Users
$result = $conn->query("SELECT id, name, email, contact_number, address FROM users WHERE role ='customer' ORDER BY id DESC");
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Customers</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
body { height:100vh; background:#1a0026; color:white; overflow:hidden; display:flex; flex-direction:column; }

/* Header */
.header { display:flex; align-items:center; justify-content:space-between; background:#11001a; border-bottom:2px solid #660066; padding:10px 20px; }
.header-left { display:flex; align-items:center; gap:12px; }
.header-left img { height:60px; border-radius:10px; }
.logo-text { display:flex; flex-direction:column; line-height:1.2; }
.logo-text span:first-child { font-size:1.4rem; font-weight:700; color:#a81ea8ff; letter-spacing:1px; }
.tagline { font-size:0.8rem; font-weight:400; color:#ccc; letter-spacing:0.5px; margin-top:2px; }
.header-right input { padding:10px 12px; background:#1a0026; border:1px solid #660066; border-radius:8px; color:white; outline:none; width:250px; }

/* Container */
.container { padding:20px; flex-grow:1; overflow-y:auto; }

/* Table */
.table-container { background:#2a0038; border:1px solid #660066; border-radius:12px; overflow:auto; box-shadow:0 8px 24px rgba(0,0,0,0.3); }
table { width:100%; border-collapse:collapse; min-width:900px; }
th, td { padding:12px; text-align:center; border-bottom:1px solid #660066; }
th { background:#11001a; color:#fff; position:sticky; top:0; z-index:1; }
tr:hover { background:#3a004e; }

/* Buttons */
.actions button, .actions a { padding:6px 12px; border-radius:6px; border:none; color:white; cursor:pointer; font-weight:500; transition:0.3s; text-decoration:none; }
.edit { background:#25d66f; } .delete { background:#e74c3c; }
.edit:hover { background:#2ecc71; transform:scale(1.05); } .delete:hover { background:#c0392b; transform:scale(1.05); }

/* Modal */
.modal { display:none; position:fixed; z-index:999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); justify-content:center; align-items:center; }
.modal-content { background:#2a0038; border:1px solid #660066; border-radius:12px; padding:25px; text-align:center; color:white; box-shadow:0 8px 24px rgba(0,0,0,0.3); }
.modal-buttons { display:flex; justify-content:center; gap:15px; margin-top:20px; }
.confirm-btn, .cancel-btn { border:none; padding:8px 16px; border-radius:5px; cursor:pointer; color:white; }
.confirm-btn { background:#25d66f; } .cancel-btn { background:#e74c3c; }

/* Pagination */
.pagination { display:flex; justify-content:center; gap:10px; margin-top:15px; }
.pagination button { background:#11001a; border:1px solid #660066; color:white; padding:8px 14px; border-radius:8px; cursor:pointer; transition:0.3s; }
.pagination button.active { background:#a81ea8; border-color:#ff66cc; }
.pagination button:hover { background:#3a004e; }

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

</style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="header-left">
    <img src="Images/finalLogo_real.png" alt="PetaLink Logo" />
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
  <div class="header-right">
    <input type="text" id="searchInput" placeholder="Search customers...">
  </div>
</div>

<!-- Main Content -->
<div class="container">
  <h1 style="margin-bottom:15px; color:#a81ea8ff;">Manage Customers</h1>
  <div class="table-container">
    <table id="usersTable">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Address</th><th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div id="pagination" class="pagination"></div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3>Are you sure you want to delete this customer?</h3>
    <div class="modal-buttons">
      <button class="confirm-btn" id="confirmDelete">Confirm</button>
      <button class="cancel-btn" onclick="closeModal()">Cancel</button>
    </div>
  </div>
</div>

<script>
let allUsers = <?php echo json_encode($users); ?>;
let filteredUsers = [...allUsers];
let currentPage = 1;
const limit = 5;

function renderUsers() {
    const tbody = document.querySelector('#usersTable tbody');
    tbody.innerHTML = '';
    const start = (currentPage - 1) * limit;
    const end = start + limit;
    filteredUsers.slice(start, end).forEach(user => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${user.id}</td>
          <td>${user.name}</td>
          <td>${user.email}</td>
          <td>${user.contact_number}</td>
          <td>${user.address}</td>
          <td class="actions">
            <a class="edit" href="edit_user.php?id=${user.id}">Edit</a>
            <button class="delete" onclick="openDeleteModal(${user.id})">Delete</button>
          </td>`;
        tbody.appendChild(tr);
    });
    renderPagination();
}

function renderPagination() {
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    const totalPages = Math.ceil(filteredUsers.length / limit);
    if (totalPages <= 1) return;

    // Previous button
    const prev = document.createElement('button');
    prev.textContent = 'Prev';
    prev.disabled = currentPage === 1;
    prev.onclick = () => { currentPage--; renderUsers(); };
    pagination.appendChild(prev);

    // Number buttons
    for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        if (i === currentPage) btn.classList.add('active');
        btn.onclick = () => { currentPage = i; renderUsers(); };
        pagination.appendChild(btn);
    }

    // Next button
    const next = document.createElement('button');
    next.textContent = 'Next';
    next.disabled = currentPage === totalPages;
    next.onclick = () => { currentPage++; renderUsers(); };
    pagination.appendChild(next);
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filteredUsers = allUsers.filter(u =>
        u.name.toLowerCase().includes(query) ||
        u.email.toLowerCase().includes(query) ||
        u.contact_number.toLowerCase().includes(query) ||
        u.address.toLowerCase().includes(query)
    );
    currentPage = 1;
    renderUsers();
});

// Delete modal logic
let deleteId = null;
const modal = document.getElementById('deleteModal');
const confirmBtn = document.getElementById('confirmDelete');
function openDeleteModal(id) { deleteId = id; modal.style.display='flex'; }
function closeModal() { modal.style.display='none'; deleteId=null; }
confirmBtn.addEventListener('click', () => { if(deleteId) window.location.href='manage_customers.php?delete='+deleteId; });
window.onclick = e => { if(e.target === modal) closeModal(); }

// Initial render
renderUsers();
</script>

</body>
</html>
<?php $conn->close(); ?>
