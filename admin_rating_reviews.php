<?php
session_start();
include 'config.php';
include 'admin_navbar.php'; // include the navbar
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ratings & Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding-top: 70px; }
        .container { margin-top: 20px; }
        .table { background: #fff; border-radius: 8px; overflow: hidden; }
        .table th { background: #343a40; color: #fff; }
        .rating-stars { color: #ffc107; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4 text-center">Customer Ratings & Reviews</h2>
    <?php
    $sql = "SELECT rr.id, 
                   u.first_name AS user_name, 
                   o.id AS order_id, 
                   b.name AS bike_name, 
                   rr.rating, 
                   rr.review, 
                   rr.created_at
            FROM reviews rr
            JOIN users u ON rr.user_id = u.id
            JOIN orders o ON rr.order_id = o.id
            LEFT JOIN bikes b ON o.bike_id = b.id
            ORDER BY rr.created_at DESC";

    $result = $conn->query($sql);
    ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Order ID</th>
                <th>Bike Name</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['order_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['bike_name'] ?? 'N/A'); ?></td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="rating-stars"><?php echo $i <= $row['rating'] ? '★' : '☆'; ?></span>
                            <?php endfor; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['review']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No ratings & reviews found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
