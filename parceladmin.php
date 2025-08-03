<?php
// DB CONNECTION
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) die("DB Error: " . $conn->connect_error);

// Update Status
if (isset($_POST['update_status'])) {
    $parcel_id = $_POST['parcel_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE parcelbooking SET status=? WHERE id=?");
    $stmt->bind_param("si", $new_status, $parcel_id);
    if ($stmt->execute()) {
        echo "<script>alert('Status updated successfully!'); window.location='parceladmin.php';</script>";
    } else {
        echo "<script>alert('Error updating status');</script>";
    }
}

// Fetch Parcels
$result = $conn->query("SELECT * FROM parcelbooking ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Parcel Admin - Manage Parcels</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: Arial, sans-serif; background:#f7f9fc; margin:0; padding:0; }
.container { max-width: 900px; margin: auto; padding: 15px; }
.card { background:#fff; padding:15px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-bottom:20px; }
h2 { text-align:center; color:#333; }
table { width:100%; border-collapse: collapse; margin-top:10px; }
th, td { border:1px solid #ddd; padding:8px; text-align:center; }
th { background:#007bff; color:white; }
select, button { padding:5px; }
button { background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#218838; }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>📦 Parcel Management</h2>
        <table>
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['tracking_id'] ?></td>
                    <td><?= $row['sender_name'] ?></td>
                    <td><?= $row['receiver_name'] ?></td>
                    <td><?= $row['pickup_address'] ?></td>
                    <td><?= $row['delivery_address'] ?></td>
                    <td>
                        <form method="POST" style="display:flex; gap:5px; justify-content:center;">
                            <input type="hidden" name="parcel_id" value="<?= $row['id'] ?>">
                            <select name="status">
                                <option <?= $row['status']=="Booked"?"selected":"" ?>>Booked</option>
                                <option <?= $row['status']=="In Transit"?"selected":"" ?>>In Transit</option>
                                <option <?= $row['status']=="Delivered"?"selected":"" ?>>Delivered</option>
                                <option <?= $row['status']=="Cancelled"?"selected":"" ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status">✅</button>
                        </form>
                    </td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
