<?php
$host = "sql205.infinityfree.com"; // your host
$dbname = "if0_39327002_nextkart"; // your database name
$username = "if0_39327002";        // your database username
$password = "dMXbCbxRoNfC";        // your database password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// Set UTF-8 encoding
$conn->set_charset("utf8");
?>
