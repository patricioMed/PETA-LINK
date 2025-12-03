<?php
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
            * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }
            body { height:100vh; display:flex; justify-content:center; align-items:center; background:radial-gradient(circle at top left, #1a0026, #11001a); color:white; overflow:hidden; }
            .modal { background: rgba(42,0,56,0.9); border:1px solid #a81ea8; border-radius:16px; padding:40px 60px; text-align:center; box-shadow:0 0 25px rgba(168,30,168,0.5); backdrop-filter:blur(15px); max-width:420px; animation:fadeIn 0.5s ease; }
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
            <p>You don\'t have permission to access this page.<br>Please log in as an Owner to continue.</p>
            <button onclick="window.location.href=\'../frontend/login.html\'">Exit</button>
        </div>
    </body>
    </html>
    ';
    exit();
}

$user_id = $_SESSION['user_id'];
// Database Connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
 include '../backend/DBconnection.php';
// Get owner_id and shop name
$ownerStmt = $conn->prepare("SELECT owner_id, shop_name FROM flowershopowners WHERE user_id = ?");
$ownerStmt->bind_param("i", $user_id);
$ownerStmt->execute();
$ownerResult = $ownerStmt->get_result();

if ($ownerRow = $ownerResult->fetch_assoc()) {
    $owner_id = $ownerRow['owner_id'];
    $shopName = htmlspecialchars($ownerRow['shop_name']);
} else {
    echo "<p>You are not registered as a flower shop owner.</p>";
    exit();
}

$feedbackMsg = "";
$editMode = false;
$editData = [];
$selectedCategories = [];

// Ensure uploads folder exists
$uploadDir = "../frontend/uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);

// DELETE
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $getFlower = $conn->prepare("SELECT flowerName, image_path FROM anniversary WHERE id = ? AND owner_id = ?");
    $getFlower->bind_param("ii", $deleteId, $owner_id);
    $getFlower->execute();
    $flowerResult = $getFlower->get_result();
    if ($flowerRow = $flowerResult->fetch_assoc()) {
        $flowerName = $flowerRow['flowerName'];
        $oldImage = $flowerRow['image_path'];

        $stmt = $conn->prepare("DELETE FROM anniversary WHERE id = ? AND owner_id = ?");
        $stmt->bind_param("ii", $deleteId, $owner_id);
        $stmt->execute();

        $stmt2 = $conn->prepare("DELETE FROM flowers WHERE owner_id = ? AND flowerName = ?");
        $stmt2->bind_param("is", $owner_id, $flowerName);
        $stmt2->execute();

        if (file_exists("../frontend/" . $oldImage)) unlink("../frontend/" . $oldImage);

        $feedbackMsg = "<p style='color:lime;'>Flower deleted successfully.</p>";
        echo "<meta http-equiv='refresh' content='2;url=" . strtok($_SERVER['REQUEST_URI'], '?') . "'>";
    }
}

// EDIT
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT flowerName, price, inclusions, image_path, availability, category FROM anniversary WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $editId, $owner_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $editMode = true;
        $editData = $row;
        $editData['id'] = $editId;
        $selectedCategories = explode(", ", $row['category']);
    }
}

// ADD/UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flowerName = $_POST['flowerName'];
    $inclusions = $_POST['inclusions']; // ✅ New field
    $price = floatval($_POST['price']);
    $availability = isset($_POST['availability']) ? intval($_POST['availability']) : 0;
    $categories = $_POST['categories'] ?? [];
    $categoryString = implode(", ", $categories);

    if (isset($_POST['edit_id'])) {
        $editId = intval($_POST['edit_id']);
        $allowedTables = ['anniversary', 'birthday', 'valentines', 'sympathy', 'others'];
        $categories = array_intersect($categories, $allowedTables);
        $newImagePath = $editData['image_path'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image = $_FILES['image'];
            $imageName = basename($image["name"]);
            $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowedTypes)) {
                $newFileName = time() . "_" . $imageName;
                $newImagePath = "uploads/" . $newFileName;
                if (move_uploaded_file($image["tmp_name"], $uploadDir . $newFileName)) {
                    if (file_exists("../frontend/" . $editData['image_path'])) {
                        unlink("../frontend/" . $editData['image_path']);
                    }
                }
            }
        }

        foreach ($categories as $cat) {
            $checkQuery = "SELECT id FROM $cat WHERE owner_id = ? AND flowerName = ?";
            $checkStmt = $conn->prepare($checkQuery);
            $checkStmt->bind_param("is", $owner_id, $editData['flowerName']);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {
                $updateQuery = "UPDATE $cat 
                                SET flowerName=?, inclusions=?, price=?, image_path=?, availability=?, category=? 
                                WHERE flowerName=? AND owner_id=?";
                $stmt = $conn->prepare($updateQuery);
                $stmt->bind_param("sssdsssi", 
                    $flowerName,
                    $inclusions,
                    $price, 
                    $newImagePath, 
                    $availability, 
                    $categoryString, 
                    $editData['flowerName'], 
                    $owner_id
                );
                $stmt->execute();
            } else {
                $insertQuery = "INSERT INTO $cat (owner_id, flowerName, inclusions, price, image_path, availability, category)
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                $insertStmt = $conn->prepare($insertQuery);
                $insertStmt->bind_param("issdiss", 
                    $owner_id, 
                    $flowerName,
                    $inclusions,
                    $price, 
                    $newImagePath, 
                    $availability, 
                    $categoryString
                );
                $insertStmt->execute();
            }
        }

        $stmt2 = $conn->prepare("UPDATE flowers 
                                 SET flowerName=?, description=?, price=?, image=?, availability=? 
                                 WHERE owner_id=? AND flowerName=?");
        $stmt2->bind_param("ssdsiis", 
            $flowerName, 
            $inclusions, // store inclusions as description
            $price, 
            $newImagePath, 
            $availability, 
            $owner_id, 
            $editData['flowerName']
        );
        $stmt2->execute();

        $feedbackMsg = "<p style='color:lime;'>Flower updated successfully in all selected categories.</p>";
        echo "<meta http-equiv='refresh' content='2;url=" . $_SERVER['PHP_SELF'] . "'>";

    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image = $_FILES['image'];
            $imageName = basename($image["name"]);
            $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg','jpeg','png','gif','webp'];

            if (in_array($ext, $allowedTypes)) {
                $newFileName = time() . "_" . $imageName;
                $targetFile = "uploads/" . $newFileName;
                if (move_uploaded_file($image["tmp_name"], $uploadDir . $newFileName)) {
                    foreach ($categories as $cat) {
                        $stmt = $conn->prepare("INSERT INTO $cat (owner_id, flowerName, inclusions, price, image_path, availability, category) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("issdsis", $owner_id, $flowerName, $inclusions, $price, $targetFile, $availability, $categoryString);
                        $stmt->execute(); 
                    }

                    $stmt2 = $conn->prepare("INSERT INTO flowers (owner_id, flowerName, description, price, image, availability, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                    $stmt2->bind_param("issisi", $owner_id, $flowerName, $inclusions, $price, $targetFile, $availability);
                    $stmt2->execute();

                    $feedbackMsg = "<p style='color:lime;'>Flower added successfully.</p>";
                    echo "<meta http-equiv='refresh' content='2;url=" . $_SERVER['PHP_SELF'] . "'>";
                } else {
                    $feedbackMsg = "<p style='color:red;'>Failed to upload image.</p>";
                }
            } else {
                $feedbackMsg = "<p style='color:red;'>Invalid image type.</p>";
            }
        } else {
            $feedbackMsg = "<p style='color:red;'>Please upload an image.</p>";
        }
    }
}

// Fetch flowers
$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
if ($editMode) {
    $stmt = $conn->prepare("SELECT id, flowerName, inclusions, price, image_path, availability, category FROM anniversary WHERE id=? AND owner_id=?");
    $stmt->bind_param("ii", $editData['id'], $owner_id);
} else {
    $stmt = $conn->prepare("SELECT id, flowerName, inclusions, price, image_path, availability, category FROM anniversary WHERE owner_id=? AND flowerName LIKE ?");
    $stmt->bind_param("is", $owner_id, $search);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $shopName ?> - Manage Anniversary Flowers</title>
<link rel="icon" type="image/png" href="Images/finalLogo_real.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="CSS/manageCategories.css">
</head>
<body>
<header>
  <div class="logo">
    <img src="../frontend/Images/PetaLink_logo.png" alt="PetaLink Logo" />
    <div class="logo-text">
      <span>PETALINK</span>
      <span class="tagline">Powered by petals, driven by links</span>
    </div>
  </div>
  <form method="GET" action="" class="search-bar">
    <input style="background-color: #fff;" type="text" name="search" placeholder="Search flowers..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit"><i class="fas fa-search"></i></button>
  </form>
</header>

<div class="main-content">
  <div class="form-section">
    <a href="ownerCategory_anniversary.php" class="back-btn"><i class="fa-sharp fa-solid fa-arrow-left"></i> Back</a>
    <h3><?= $editMode ? "Edit Flower for Anniversary" : "Add New Flower for Anniversary" ?></h3>
    <div class="message"><?= $feedbackMsg ?></div>
    <form action="" method="post" enctype="multipart/form-data">
      <input type="text" name="flowerName" value="<?= $editMode ? htmlspecialchars($editData['flowerName']) : '' ?>" placeholder="Flower Name" required>
      
      <!-- Inclusions Field -->
      <input type="text" name="inclusions" value="<?= $editMode ? htmlspecialchars($editData['inclusions'] ?? '') : '' ?>" placeholder="Inclusions (e.g., Free Vase, Ribbon, Note Card)" required>

      <input type="number" name="price" value="<?= $editMode ? htmlspecialchars($editData['price']) : '' ?>" placeholder="Price" required>
      <?php if (!$editMode): ?>
        <input type="file" name="image" accept="image/*" required>
      <?php else: ?>
        <input type="file" name="image" accept="image/*">
        <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
      <?php endif; ?>
      <div style="margin:10px 0;">
        <label>Select Tags:</label><br>
        <input type="checkbox" name="categories[]" value="anniversary" <?= in_array("anniversary",$selectedCategories)?'checked':'' ?>> Anniversary <br>
        <input type="checkbox" name="categories[]" value="birthday" <?= in_array("birthday",$selectedCategories)?'checked':'' ?>> Birthday <br>
        <input type="checkbox" name="categories[]" value="valentines" <?= in_array("valentines",$selectedCategories)?'checked':'' ?>> Valentines <br>
        <input type="checkbox" name="categories[]" value="sympathy" <?= in_array("sympathy",$selectedCategories)?'checked':'' ?>> Sympathy <br>
        <input type="checkbox" name="categories[]" value="others" <?= in_array("others",$selectedCategories)?'checked':'' ?>> Others <br>
      </div>
      <div style="position:relative; width:100%;">
        <select class="availability" name="availability" required style="width:100%; padding:10px 40px 10px 15px; border-radius:10px; border:1px solid #11001a; background:#11001a; color:#fff; font-weight:500; backdrop-filter:blur(10px); outline:none; appearance:none; cursor:pointer;">
          <option value="1" <?= ($editMode && $editData['availability']==1) ? 'selected' : '' ?>>Available</option>
          <option value="0" <?= ($editMode && $editData['availability']==0) ? 'selected' : '' ?>>Unavailable</option>
        </select>
        <i class="fa-solid fa-chevron-down" style="position:absolute; right:15px; top:35%; transform:translateY(-50%); color:#fff; pointer-events:none;"></i>
      </div>
      <button type="submit" class="submit-btn"><?= $editMode ? "Update Flower" : "Add Flower" ?></button>
    </form>
  </div>
</div>

<script>
let deleteId = null;
function openModal(id) {
    deleteId = id;
    document.getElementById("deleteModal").style.display = "flex";
}
function closeModal() {
    document.getElementById("deleteModal").style.display = "none";
    deleteId = null;
}
document.getElementById("confirmDelete").addEventListener("click", function() {
    if (deleteId) {
        window.location.href = "?delete=" + deleteId;
    }
});
</script>
</body>
</html>
