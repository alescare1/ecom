<?php
$conn = new mysqli("sql205.infinityfree.com", "if0_39327002", "dMXbCbxRoNfC", "if0_39327002_nextkart");
if ($conn->connect_error) die("DB Error: " . $conn->connect_error);

// Handle Booking
if (isset($_POST['book_parcel'])) {
    $sender = $_POST['sender_name'];
    $receiver = $_POST['receiver_name'];
    $pickup = $_POST['pickup_address'];
    $delivery = $_POST['delivery_address'];
    $weight = $_POST['weight'];
    $payment = $_POST['payment_method'];
    $status = "Booked";
    $tracking_id = "PKL" . strtoupper(substr(md5(uniqid()), 0, 8));

    $stmt = $conn->prepare("INSERT INTO parcelbooking (sender_name, receiver_name, pickup_address, delivery_address, weight, payment_method, status, tracking_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssssss", $sender, $receiver, $pickup, $delivery, $weight, $payment, $status, $tracking_id);
    $stmt->execute();
    echo "<script>alert('Parcel booked! Tracking ID: $tracking_id');</script>";
}

// Handle Tracking
$tracking_result = null;
if (isset($_POST['track_parcel'])) {
    $track_id = $_POST['tracking_id'];
    $res = $conn->query("SELECT * FROM parcelbooking WHERE tracking_id='$track_id'");
    $tracking_result = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Parcel Booking & Tracking</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: Arial, sans-serif; margin:0; background:#f7f9fc; }
.container { max-width: 500px; margin: auto; padding: 15px; }
.card { background:#fff; padding:15px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-bottom:20px; }
h2 { text-align:center; color:#333; }
input, select, textarea { width:100%; padding:10px; margin-top:8px; border:1px solid #ccc; border-radius:6px; }
button { width:100%; padding:12px; margin-top:10px; background:#007bff; color:white; border:none; border-radius:6px; font-size:16px; }
button:hover { background:#0056b3; }
.track-info { background:#e9f5ff; padding:10px; border-radius:6px; margin-top:10px; }
</style>
</head>
<body>

<div class="container">
    <!-- Booking Section -->
    <div class="card">
        <h2>📦 Book Parcel</h2>
        <form method="POST">
            <input type="text" name="sender_name" placeholder="Sender Name" required>
            <input type="text" name="receiver_name" placeholder="Receiver Name" required>
            <textarea name="pickup_address" placeholder="Pickup Address" required></textarea>
            <textarea name="delivery_address" placeholder="Delivery Address" required></textarea>
            <input type="number" step="0.1" name="weight" placeholder="Weight (kg)" required>
            <select name="payment_method" required>
                <option value="">Select Payment</option>
                <option>Cash on Delivery</option>
                <option>UPI</option>
                <option>Credit/Debit Card</option>
            </select>
            <button type="submit" name="book_parcel">Book Parcel</button>
        </form>
    </div>

    <!-- Tracking Section -->
    <div class="card">
        <h2>🔍 Track Parcel</h2>
        <form method="POST">
            <input type="text" name="tracking_id" placeholder="Enter Tracking ID" required>
            <button type="submit" name="track_parcel">Track</button>
        </form>

        <?php if ($tracking_result): ?>
            <div class="track-info">
                <strong>Status:</strong> <?= $tracking_result['status'] ?><br>
                <strong>Sender:</strong> <?= $tracking_result['sender_name'] ?><br>
                <strong>Receiver:</strong> <?= $tracking_result['receiver_name'] ?><br>
                <strong>From:</strong> <?= $tracking_result['pickup_address'] ?><br>
                <strong>To:</strong> <?= $tracking_result['delivery_address'] ?><br>
                <strong>Booked On:</strong> <?= $tracking_result['created_at'] ?><br>
            </div>
        <?php elseif (isset($_POST['track_parcel'])): ?>
            <div class="track-info" style="color:red;">Tracking ID not found!</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
