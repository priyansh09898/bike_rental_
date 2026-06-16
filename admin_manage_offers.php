<?php
include 'config.php';

// Add Offer
if (isset($_POST['add_offer'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $discount = $_POST['discount'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $status = $_POST['status'];

    // Image Upload
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = 'uploads/' . time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $conn->query("INSERT INTO offers (title, description, discount_percent, start_date, end_date, status, image) 
                  VALUES ('$title','$description','$discount','$start','$end','$status','$image')");
}

// Delete Offer
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM offers WHERE id=$id");
}

$offers = $conn->query("SELECT * FROM offers ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Offers & Discounts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4">Manage Offers & Discounts</h2>

    <!-- Add Offer Form -->
    <form method="POST" enctype="multipart/form-data" class="mb-4">
        <div class="row g-2">
            <div class="col-md-3"><input type="text" name="title" class="form-control" placeholder="Offer Title" required></div>
            <div class="col-md-2"><input type="number" name="discount" class="form-control" placeholder="Discount %" required></div>
            <div class="col-md-2"><input type="date" name="start_date" class="form-control" required></div>
            <div class="col-md-2"><input type="date" name="end_date" class="form-control" required></div>
            <div class="col-md-3"><input type="text" name="description" class="form-control" placeholder="Description"></div>
            <div class="col-md-3 mt-2"><input type="file" name="image" class="form-control" required></div>
            <div class="col-md-2 mt-2">
                <select name="status" class="form-control" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <button type="submit" name="add_offer" class="btn btn-success mt-3">Add Offer</button>
    </form>

    <!-- Offers Table -->
    <table class="table table-bordered table-striped">
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Discount</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $offers->fetch_assoc()) { ?>
            <tr>
                <td><img src="<?php echo $row['image']; ?>" width="100"></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['discount_percent']; ?>%</td>
                <td><?php echo $row['start_date']; ?></td>
                <td><?php echo $row['end_date']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td>
                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
