<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_helloworld"
);

if ($conn->connect_error) {
    die("❌ DB connection failed: " . $conn->connect_error);
}
echo "✅ DB connection OK!";
?>
