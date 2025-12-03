<?php
$conn = new mysqli("sql100.infinityfree.com", "if0_40576462", "projectPetalink", "if0_40576462_db_petalink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
