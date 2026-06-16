<?php
session_start();
include 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $name = htmlspecialchars($_POST['name']);
    $type = htmlspecialchars($_POST['type']);
    $brand = htmlspecialchars($_POST['brand']);
    $price = floatval($_POST['price']);
    $description = htmlspecialchars($_POST['description']); // Ensure this is sanitized properly
    $stock = isset($_POST['stock']) ? 1 : 0; // Checkbox handling for stock availability
    
    // Initialize variables for image upload
    $image = '';
    $uploadOk = 1;
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Validate image file type
    $allowedFileTypes = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($imageFileType, $allowedFileTypes)) {
        $_SESSION['message'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $_SESSION['message'] = "Sorry, your file was not uploaded.";
    } else {
        // Attempt to upload the file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $image = htmlspecialchars($_FILES['image']['name']); // Sanitize image name

            // Insert bike details into the database
            $sql = "INSERT INTO bikes (name, type, brand, price, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("sssdiis", $name, $type, $brand, $price, $stock, $description, $image);

                // Execute the statement and handle success or error messages
                if ($stmt->execute()) {
                    $_SESSION['message'] = "New bike added successfully.";
                } else {
                    $_SESSION['message'] = "Error: " . $stmt->error;
                }

                $stmt->close();
            } else {
                $_SESSION['message'] = "Failed to prepare SQL statement.";
            }
        } else {
            $_SESSION['message'] = "Sorry, there was an error uploading your file.";
        }
    }

    // Redirect after processing
    header('Location: admin_bike_data.php');
    exit(); // Make sure to exit after header redirect
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            color: #333;
            font-family: 'Arial', sans-serif;
        }

        .container {
            margin-top: 5rem;
        }

        h1 {
            color: #003366;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 15px;
        }

        .btn-submit {
            background-color: #007bff;
            color: white;
            border-radius: 15px;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Bike</h1>

        <!-- Display Success/Error Message -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <form action="admin_add_bike.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Bike Name</label>
                <input type="text" class="form-control" id="name" name="name" d>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" class="form-control" id="type" name="type" required>
            </div>
            <div class="mb-3">
                <label for="brand" class="form-label">Brand</label>
                <input type="text" class="form-control" id="brand" name="brand" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock Availability</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="stock" name="stock">
                    <label class="form-check-label" for="stock">Available in Stock</label>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>
            <button type="submit" class="btn btn-submit">Add Bike</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
