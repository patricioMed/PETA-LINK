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

$user_id  = $_SESSION['user_id'];
$owner_id = $_SESSION['owner_id'] ?? null;

if (!$owner_id) {
    die("No owner account found for this verification.");
}

// Database connection
// $conn = new mysqli("localhost", "root", "patricioMed", "project_petalink");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
include '../backend/DBconnection.php';

// User-specific upload directory
$userDir = "../frontend/verification/" . $user_id . "/"; 
if (!file_exists($userDir)) {
    mkdir($userDir, 0777, true);
}

// Allowed file extensions
$allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];

// Fields in your form
$fields = [
    "dti_registration",
    "barangay_clearance",
    "business_permit",
    "bir_certificate",
    "fire_safety",
    "sanitary_permit",
    "zoning_clearance",
    "sss_philhealth_pagibig"
];

$filePaths = [];

// Handle file uploads
foreach ($fields as $field) {
    $filePaths[$field] = null;

    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
        $fileTmp  = $_FILES[$field]['tmp_name'];
        $fileName = basename($_FILES[$field]['name']);
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($fileExt, $allowedTypes)) {
            $newFileName = $field . "_" . time() . "." . $fileExt;
            $targetPath = $userDir . $newFileName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $filePaths[$field] = $targetPath;
            }
        }
    }
}

// Insert into verification table including owner_id
$sql = "INSERT INTO verification (
            user_id, owner_id, dti_registration, barangay_clearance, business_permit, bir_certificate,
            fire_safety, sanitary_permit, zoning_clearance, sss_philhealth_pagibig, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "iissssssss",
    $user_id,
    $owner_id,
    $filePaths["dti_registration"],
    $filePaths["barangay_clearance"],
    $filePaths["business_permit"],
    $filePaths["bir_certificate"],
    $filePaths["fire_safety"],
    $filePaths["sanitary_permit"],
    $filePaths["zoning_clearance"],
    $filePaths["sss_philhealth_pagibig"]
);

if ($stmt->execute()) {
    // Clear owner_id from session after successful use
    unset($_SESSION['owner_id']);

    // echo "<script>alert('Verification documents submitted successfully!'); window.location.href='accountUpgrade.php';</script>";
    echo "Verification documents submitted successfully!";
    
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

<?php
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.html");
//     exit();
// }

// $user_id = $_SESSION['user_id'];

// // Database connection
// $conn = new mysqli("localhost", "root", "patricioMed", "petalinkKathstone");
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// // User-specific upload directory
// $userDir = "../frontend/verification/" . $user_id . "/"; 
// if (!file_exists($userDir)) {
//     mkdir($userDir, 0777, true);
// }

// // Allowed file extensions
// $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];

// // Fields in your form
// $fields = [
//     "dti_registration",
//     "barangay_clearance",
//     "business_permit",
//     "bir_certificate",
//     "fire_safety",
//     "sanitary_permit",
//     "zoning_clearance",
//     "sss_philhealth_pagibig"
// ];

// $filePaths = [];

// // Handle file uploads
// foreach ($fields as $field) {
//     $filePaths[$field] = null;

//     if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
//         $fileTmp  = $_FILES[$field]['tmp_name'];
//         $fileName = basename($_FILES[$field]['name']);
//         $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

//         if (in_array($fileExt, $allowedTypes)) {
//             $newFileName = $field . "_" . time() . "." . $fileExt;
//             $targetPath = $userDir . $newFileName;

//             if (move_uploaded_file($fileTmp, $targetPath)) {
//                 $filePaths[$field] = $targetPath;
//             }
//         }
//     }
// }

// // Insert into verification table
// $sql = "INSERT INTO verification (
//             user_id, dti_registration, barangay_clearance, business_permit, bir_certificate,
//             fire_safety, sanitary_permit, zoning_clearance, sss_philhealth_pagibig, status
//         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

// $stmt = $conn->prepare($sql);
// $stmt->bind_param(
//     "issssssss",
//     $user_id,
//     $filePaths["dti_registration"],
//     $filePaths["barangay_clearance"],
//     $filePaths["business_permit"],
//     $filePaths["bir_certificate"],
//     $filePaths["fire_safety"],
//     $filePaths["sanitary_permit"],
//     $filePaths["zoning_clearance"],
//     $filePaths["sss_philhealth_pagibig"]
// );

// if ($stmt->execute()) {
//     echo "<script>alert('Verification documents submitted successfully!'); window.location.href='accountUpgraded.php';</script>";
// } else {
//     echo "Error: " . $stmt->error;
// }

// $stmt->close();
// $conn->close();
?>
