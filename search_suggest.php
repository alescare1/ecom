<?php
header('Content-Type: application/json');

$conn = new mysqli(
  "sql205.infinityfree.com",
  "if0_39327002",
  "dMXbCbxRoNfC",
  "if0_39327002_nextkart"
);

if ($conn->connect_error) {
  echo json_encode([]);
  exit;
}

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

$sql = "SELECT id, name, image, price FROM products WHERE name LIKE '%$q%' OR category LIKE '%$q%' LIMIT 10";
$res = $conn->query($sql);

$results = [];
if ($res && $res->num_rows > 0) {
  while ($row = $res->fetch_assoc()) {
    $results[] = $row;
  }
}
echo json_encode($results);
?>

