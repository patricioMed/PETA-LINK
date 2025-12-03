<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'customer') {
    die("Access Denied");
}

// $conn = new mysqli("localhost","root","patricioMed","project_petalink");
// if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);
include 'DBconnection.php';
$user_id = $_SESSION['user_id'];

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$contact_number = trim($_POST['contact_number']);
$address = trim($_POST['address']);
$password = trim($_POST['password']);
$role = isset($_POST['role']) ? trim($_POST['role']) : 'customer';

// Basic validation
if(strlen($name)<2 || strlen($email)<5 || strlen($contact_number)<5) die("Invalid input.");

// Update customer info
$stmt = $conn->prepare("UPDATE users SET name=?, email=?, contact_number=?, address=? ".(!empty($password)?", password=?":"")." WHERE id=?");
if(!empty($password)){
    $hashed = password_hash($password,PASSWORD_DEFAULT);
    $stmt->bind_param("sssssi",$name,$email,$contact_number,$address,$hashed,$user_id);
} else {
    $stmt->bind_param("ssssi",$name,$email,$contact_number,$address,$user_id);
}
$stmt->execute();
$stmt->close();

$conn->close();
echo "<script>window.top.location.reload();</script>";
exit();
?>
