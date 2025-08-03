<?php
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$limit = 6;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM products WHERE name LIKE ? OR category LIKE ? LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ssii", $like, $like, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo '<div class="col-md-4 col-sm-6">';
    echo '<div class="product-card">';
    echo '<img src="' . htmlspecialchars($row["image_url"]) . '" alt="Product">';
    echo '<h5>' . htmlspecialchars($row["name"]) . '</h5>';
    echo '<p>₹' . number_format($row["price"], 2) . '</p>';
    echo '</div></div>';
  }
} else {
  echo '<div class="col-12 text-center"><p>No products found.</p></div>';
}
?>
