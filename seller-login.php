<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['seller_id'])) {
    header("Location: seller-dashboard.php");
    exit();
}

// Database connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_nextkart"
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $conn->real_escape_string($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM sellers WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $seller = $result->fetch_assoc();

        if (password_verify($password, $seller["password"])) {
            $_SESSION["seller_id"] = $seller["id"];
            $_SESSION["store_name"] = $seller["store_name"];
            header("Location: seller-dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Seller not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Login - NextKart</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f3f3f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        .login-box h2 {
            margin-bottom: 1rem;
            color: #333;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 0.5rem 0 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .btn {
            background: #00c853;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .link {
            text-align: center;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Seller Login</h2>

    <?php if (!empty($error)) { echo "<div class='error'>$error</div>"; } ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" class="btn">Login</button>
    </form>

    <div class="link">
        Don't have an account? <a href="seller-register.php">Register here</a>
    </div>
</div>
</body>
</html>
