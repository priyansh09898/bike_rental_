<?php
include 'config.php';
$result = $conn->query("SELECT o.*, b.name as bike_name FROM orders o JOIN bikes b ON o.bike_id = b.id ORDER BY o.id DESC");
?>
<h2>All Orders</h2>
<table border="1">
<tr><th>ID</th><th>Bike</th><th>Customer</th><th>Phone</th><th>Status</th><th>Date</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['bike_name'] ?></td>
    <td><?= $row['delivery_name'] ?></td>
    <td><?= $row['delivery_phone'] ?></td>
    <td><?= $row['payment_status'] ?></td>
    <td><?= $row['order_date'] ?></td>
</tr>
<?php endwhile; ?>
</table>
