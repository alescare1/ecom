<?php
session_start();

// DB connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_nextkart"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle login form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, name, password FROM sellers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $seller = $result->fetch_assoc();
            if (password_verify($password, $seller['password'])) {
                // Login success
                $_SESSION['seller_id'] = $seller['id'];
                $_SESSION['seller_name'] = $seller['name'];
                header("Location: seller_dashboard.php");
                exit;
            } else {
                $message = "Invalid email or password.";
            }
        } else {
            $message = "Invalid email or password.";
        }
    } else {
        $message = "Please enter both email and password.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seller Login</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background: #f7f7f7; }
.container { max-width: 400px; margin: 50px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 20px; }
input, button { width: 100%; padding: 10px; margin: 10px 0; }
.message { color: red; text-align: center; }
a { display: block; text-align: center; margin-top: 10px; }
</style>
</head>
<body>

<div class="container">
    <h2>Seller Login</h2>

    <?php if ($message): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>

    <a href="seller_register_form.php">Don’t have an account? Register here</a>
</div>

</body>
</html>
