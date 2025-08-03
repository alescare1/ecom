<?php
session_start();

// Check if seller is logged in
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

// DB connection
$conn = new mysqli(
    "sql205.infinityfree.com",
    "if0_39327002",
    "dMXbCbxRoNfC",
    "if0_39327002_nextkart"
);

if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

$message = "";
$product_name = "";
$price = "";
$category = "";
$description = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    
    // Keep values for repopulating form
    $product_name = $name;
    $price_val = $price;
    $category_val = $category;
    $description_val = $description;

    // Handle image upload
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadsDir = __DIR__ . "/uploads/";
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $filename = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = "uploads/" . $filename;
        } else {
            $message = "<p class='error'>❌ Failed to upload image.</p>";
        }
    }

    if (empty($message)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, category, description, seller_id, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdssis", $name, $price, $category, $description, $seller_id, $imagePath);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Product added successfully!</p>";
            // Clear form values on success
            $product_name = $price_val = $category_val = $description_val = "";
        } else {
            $message = "<p class='error'>❌ Failed to add product: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product | Seller Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary: #6c5ce7;
    --primary-dark: #5649c9;
    --secondary: #00cec9;
    --success: #00b894;
    --danger: #ff7675;
    --dark: #2d3436;
    --light: #f7f9fc;
    --gray: #dfe6e9;
    --shadow: 0 10px 30px rgba(0,0,0,0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e7ff 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    color: var(--dark);
}

/* Animated background elements */
.bg-elements {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
}

.bg-circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    filter: blur(60px);
    animation: float 25s infinite ease-in-out;
}

.circle-1 {
    width: 300px;
    height: 300px;
    background: var(--primary);
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.circle-2 {
    width: 200px;
    height: 200px;
    background: var(--secondary);
    top: 60%;
    right: 10%;
    animation-delay: 5s;
}

.circle-3 {
    width: 250px;
    height: 250px;
    background: var(--success);
    bottom: 10%;
    left: 20%;
    animation-delay: 10s;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    25% { transform: translate(50px, -60px) rotate(15deg); }
    50% { transform: translate(-70px, 40px) rotate(-10deg); }
    75% { transform: translate(-40px, -50px) rotate(5deg); }
}

.container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: var(--shadow);
    max-width: 500px;
    width: 100%;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.5);
    transform: translateY(0);
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 25px;
    text-align: center;
    position: relative;
}

.header::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: var(--secondary);
    border-radius: 2px;
}

.header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.header p {
    font-size: 0.95rem;
    opacity: 0.9;
}

.form-container {
    padding: 30px;
}

.message {
    margin-bottom: 25px;
    padding: 15px;
    border-radius: 12px;
    text-align: center;
    font-weight: 500;
    animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.success {
    background: rgba(0, 184, 148, 0.15);
    color: var(--success);
    border: 1px solid rgba(0, 184, 148, 0.3);
}

.error {
    background: rgba(255, 118, 117, 0.15);
    color: var(--danger);
    border: 1px solid rgba(255, 118, 117, 0.3);
}

.form-group {
    margin-bottom: 25px;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-group label i {
    color: var(--primary);
    width: 20px;
    text-align: center;
}

.form-control {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border: 1px solid var(--gray);
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: rgba(245, 247, 250, 0.7);
    color: var(--dark);
    position: relative;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
    background: white;
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary);
    font-size: 1.1rem;
    z-index: 2;
}

/* File upload styling */
.file-upload {
    position: relative;
    display: inline-block;
    width: 100%;
}

.file-upload-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    background: rgba(245, 247, 250, 0.7);
    border: 1px dashed var(--gray);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #666;
}

.file-upload-label:hover {
    background: rgba(220, 222, 250, 0.3);
    border-color: var(--primary);
}

.file-upload-label i {
    color: var(--primary);
    font-size: 1.2rem;
}

.file-upload-input {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

/* Button styling */
.btn {
    display: block;
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    font-weight: 600;
    font-size: 1.05rem;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.4s ease;
    box-shadow: 0 6px 15px rgba(108, 92, 231, 0.4);
    position: relative;
    overflow: hidden;
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(108, 92, 231, 0.5);
}

.btn:active {
    transform: translateY(0);
}

.btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    transform: translateX(-100%);
    transition: transform 0.5s ease;
}

.btn:hover::after {
    transform: translateX(100%);
}

.btn i {
    margin-right: 10px;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 25px;
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.back-link:hover {
    color: var(--primary-dark);
    transform: translateX(-5px);
}

/* Animation for form elements */
@keyframes slideIn {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
}

.form-group {
    animation: slideIn 0.5s ease-out;
    animation-fill-mode: both;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
.form-group:nth-child(5) { animation-delay: 0.5s; }
.form-group:nth-child(6) { animation-delay: 0.6s; }

/* Responsive design */
@media (max-width: 576px) {
    .container {
        margin: 15px;
        padding: 0;
    }
    
    .header {
        padding: 20px 15px;
    }
    
    .form-container {
        padding: 25px 20px;
    }
    
    .header h1 {
        font-size: 1.5rem;
    }
    
    .form-control {
        padding: 12px 15px 12px 40px;
    }
    
    .btn {
        padding: 14px;
    }
}
</style>
</head>
<body>
    <!-- Animated background elements -->
    <div class="bg-elements">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        <div class="bg-circle circle-3"></div>
    </div>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-cube"></i> Add New Product</h1>
            <p>Fill in the details to list your product</p>
        </div>
        
        <div class="form-container">
            <?= $message; ?>
            
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name"><i class="fas fa-tag"></i> Product Name</label>
                    <div class="input-container">
                        <i class="fas fa-tag input-icon"></i>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name" required value="<?= htmlspecialchars($product_name); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="price"><i class="fas fa-dollar-sign"></i> Price</label>
                    <div class="input-container">
                        <i class="fas fa-dollar-sign input-icon"></i>
                        <input type="number" step="0.01" id="price" name="price" class="form-control" placeholder="Enter price" required value="<?= htmlspecialchars($price); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="category"><i class="fas fa-layer-group"></i> Category</label>
                    <div class="input-container">
                        <i class="fas fa-layer-group input-icon"></i>
                        <input type="text" id="category" name="category" class="form-control" placeholder="Enter category" value="<?= htmlspecialchars($category); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description"><i class="fas fa-align-left"></i> Description</label>
                    <div class="input-container">
                        <i class="fas fa-align-left input-icon"></i>
                        <textarea id="description" name="description" class="form-control" placeholder="Enter product description" rows="3"><?= htmlspecialchars($description); ?></textarea>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Product Image</label>
                    <div class="file-upload">
                        <label class="file-upload-label">
                            <span id="file-name">Choose an image...</span>
                            <i class="fas fa-cloud-upload-alt"></i>
                        </label>
                        <input type="file" id="image" name="image" class="file-upload-input">
                    </div>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-plus-circle"></i> Add Product
                </button>
            </form>
            
            <a href="seller_dashboard.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script>
        // Update file name display
        document.getElementById('image').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Choose an image...';
            document.getElementById('file-name').textContent = fileName;
        });
        
        // Add animation to form on load
        document.addEventListener('DOMContentLoaded', function() {
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.animationDelay = `${0.1 * index}s`;
            });
        });
    </script>
</body>
</html>