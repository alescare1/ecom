<?php
session_start();

// Handle POST to save response
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['response']) && $_POST['response'] === 'yes') {
    // DB connection
    $conn = new mysqli(
        "sql205.infinityfree.com",     // Host
        "if0_39327002",                // Username
        "dMXbCbxRoNfC",                // Password
        "if0_39327002_nextkart"        // Database
    );

    if ($conn->connect_error) {
        die("DB connection failed: " . $conn->connect_error);
    }

    $seller_id = isset($_SESSION['seller_id']) ? intval($_SESSION['seller_id']) : null;

    $stmt = $conn->prepare("INSERT INTO yes_responses (seller_id, response) VALUES (?, 'yes')");
    $stmt->bind_param("i", $seller_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    echo "✅ Saved to DB!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Do you love me? ;)</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f7fb;
    margin: 0;
    padding: 0;
}

.container {
    margin: 50px auto;
    width: 500px;
    text-align: center;
    position: relative;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

h1 {
    font-size: 24px;
    color: #333;
    margin-bottom: 30px;
}

button {
    padding: 12px 20px;
    margin: 10px;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
}

button#yesBtn {
    background: #28a745;
    color: #fff;
}

button#noBtn {
    background: #dc3545;
    color: #fff;
    position: absolute;
    left: 300px;
    top: 100px;
}
</style>
</head>
<body>

<div class="container">
    <h1>Do you love me? 😉</h1>
    <button id="yesBtn">Yes</button>
    <button id="noBtn">No</button>
</div>

<script>
let x = 1;
const yesBtn = document.getElementById("yesBtn");
const noBtn = document.getElementById("noBtn");

noBtn.onmouseover = function () {
    if (x === 1) {
        noBtn.style.left = "30%";
        x++;
    } else if (x === 2) {
        noBtn.style.top = "70%";
        x++;
    } else {
        x = 1;
        noBtn.style.top = "100px";
        noBtn.style.left = "300px";
    }
};

yesBtn.onclick = function () {
    // Browser notification
    if (Notification.permission === "granted") {
        new Notification("❤️ Aww! Thank you!");
    } else if (Notification.permission !== "denied") {
        Notification.requestPermission().then(permission => {
            if (permission === "granted") {
                new Notification("❤️ Aww! Thank you!");
            }
        });
    }

    // Save to DB
    fetch("yesno.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "response=yes"
    })
    .then(res => res.text())
    .then(data => {
        console.log(data);
    })
    .catch(err => console.error(err));
};
</script>

</body>
</html>
