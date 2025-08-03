<?php
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 6;

$sql = "SELECT COUNT(*) as total FROM products WHERE name LIKE ? OR category LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();
$total = $result->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

for ($i = 1; $i <= $totalPages; $i++) {
  echo '<li class="page-item ' . ($i == 1 ? 'active' : '') . '">';
  echo '<a class="page-link" href="#" data-page="' . $i . '">' . $i . '</a>';
  echo '</li>';
}
?>
