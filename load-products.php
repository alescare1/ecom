<?php
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) die("Connection failed");

$limit = intval($_POST['limit'] ?? 10);
$offset = intval($_POST['offset'] ?? 0);
$search = $conn->real_escape_string($_POST['search'] ?? '');
$category = $conn->real_escape_string($_POST['category'] ?? '');

$where = "1=1";
if ($search) $where .= " AND name LIKE '%$search%'";
if ($category) $where .= " AND category='$category'";

$sql = "SELECT * FROM products WHERE $where LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
  $img = htmlspecialchars($row['image']);
  $name = htmlspecialchars($row['name']);
  $price = number_format($row['price'], 2);
  $id = $row['id'];

  echo "
    <div class='product-card'>
      <a href='product-preview.php?id=$id'>
        <img src='$img' alt='$name'/>
        <div class='info'>
          <h4>$name</h4>
          <p>₹$price</p>
        </div>
      </a>
    </div>
  ";
}
?>
