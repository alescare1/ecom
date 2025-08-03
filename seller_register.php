<?php
// DB connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_nextkart"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $store_name = $_POST['store_name'];
    $owner_name = $_POST['owner_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO sellers (store_name, owner_name, email, phone, password, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $store_name, $owner_name, $email, $phone, $password, $address);

    if ($stmt->execute()) {
        $msg = "Registration successful! You can now login.";
    } else {
        $msg = "Error: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Registration - NextKart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        .container { background: white; padding: 20px; max-width: 500px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2e8b57; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 10px; background: #2e8b57; color: white; border: none; border-radius: 5px; font-size: 16px; }
        .msg { text-align: center; color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Your Store</h2>
        <?php if ($msg): ?>
            <p class="msg"><?= $msg ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="store_name" placeholder="Store Name" required>
            <input type="text" name="owner_name" placeholder="Owner Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <textarea name="address" placeholder="Store Address" required></textarea>
            <button type="submit">Register Store</button>
        </form>
    </div>
</body>
</html>
