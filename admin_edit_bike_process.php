<?php
ob_start(); // Start output buffering
session_start();
include 'config.php';
include 'admin_navbar.php'; // Include the admin navbar

// Check if bike ID is provided and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = 'Invalid bike ID.';
    header('Location: admin_bike_data.php');
    exit;
}

$bikeId = (int)$_GET['id'];

// Fetch bike details
$sql = "SELECT id, name, type, price, image, brand, description, stock FROM bikes WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['message'] = 'Database error: ' . $conn->error;
    header('Location: admin_bike_data.php');
    exit;
}

$stmt->bind_param("i", $bikeId);
$stmt->execute();
$bike = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$bike) {
    $_SESSION['message'] = 'Bike not found.';
    header('Location: admin_bike_data.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $brand = $conn->real_escape_string($_POST['brand']);
    $price = (float)$_POST['price'];
    $stock = isset($_POST['stock']) ? 1 : 0; // Checkbox returns true/false
    $description = $conn->real_escape_string($_POST['description']);

    // Handle file upload if a new image is provided
    $image = $bike['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = 'uploads/';
        $targetFile = $targetDir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        
        // Validate file type and size (e.g., allow only jpg, png, and gif images, and limit size to 5MB)
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        $fileSize = $_FILES['image']['size'];

        if (in_array($imageFileType, $allowedTypes) && $fileSize <= $maxSize) {
            // Check if file is a valid image
            $check = getimagesize($_FILES['image']['tmp_name']);
            if ($check !== false) {
                // Remove old image if it exists
                if ($image && file_exists($targetDir . $image)) {
                    unlink($targetDir . $image);
                }

                // Move the uploaded file
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = basename($_FILES['image']['name']); // Update image filename
                } else {
                    $_SESSION['message'] = 'Error uploading file.';
                    header('Location: admin_bike_data.php');
                    exit;
                }
            } else {
                $_SESSION['message'] = 'File is not a valid image.';
                header('Location: admin_bike_data.php');
                exit;
            }
        } else {
            $_SESSION['message'] = 'Invalid file type or size.';
            header('Location: admin_bike_data.php');
            exit;
        }
    }

    // Update bike details in the database
    $sql = "UPDATE bikes SET name = ?, type = ?, brand = ?, price = ?, stock = ?, description = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $_SESSION['message'] = 'Database error: ' . $conn->error;
        header('Location: admin_bike_data.php');
        exit;
    }

    // Correctly binding parameters
    $stmt->bind_param("sssdissi", $name, $type, $brand, $price, $stock, $description, $image, $bikeId);

    if ($stmt->execute()) {
        $_SESSION['message'] = 'Bike details updated successfully.';
    } else {
        $_SESSION['message'] = 'Error updating bike details: ' . $stmt->error;
    }

    $stmt->close();
    header('Location: admin_bike_data.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            color: #333;
            margin-top: 5rem;
            font-family: 'Arial', sans-serif;
        }

        h1 {
            color: #003366;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .alert {
            font-size: 1.2rem;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .img-thumbnail {
            max-width: 150px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Edit Bike</h1>

        <!-- Display Success/Error Message -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Edit Bike Form -->
        <div class="card">
            <div class="card-body">
                <form action="admin_edit_bike_process.php?id=<?php echo $bikeId; ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($bike['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <input type="text" class="form-control" id="type" name="type" value="<?php echo htmlspecialchars($bike['type']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="brand" class="form-label">Brand</label>
                        <input type="text" class="form-control" id="brand" name="brand" value="<?php echo htmlspecialchars($bike['brand']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($bike['price']); ?>" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock Availability</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="stock" name="stock" <?php echo $bike['stock'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="stock">Available in Stock</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($bike['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <?php if ($bike['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" alt="<?php echo htmlspecialchars($bike['name']); ?>" class="img-thumbnail mt-2">
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Bike</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
ob_end_flush(); // Flush the output buffer
?>
