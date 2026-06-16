<?php
// Include database connection
include 'config.php'; // Ensure this points to your DB connection file

// Handle resolve and delete actions
if (isset($_GET['resolve_id'])) {
    $resolve_id = intval($_GET['resolve_id']);
    $conn->query("UPDATE contact_messages SET status = 'Resolved' WHERE id = $resolve_id");
    header('Location: admin_contact_messages.php');
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM contact_messages WHERE id = $delete_id");
    header('Location: admin_contact_messages.php');
    exit();
}

// Fetch messages from the database
$query = "SELECT * FROM contact_messages"; // Replace 'contact_messages' with your actual table name
$result = $conn->query($query); // Execute the query and assign the result to $result

if (!$result) {
    // Handle the case where the query fails
    echo "Error fetching contact messages: " . $conn->error;
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e3f2fd;
            color: #1a237e;
            margin-top: 5rem;
            font-family: 'Arial', sans-serif;
        }

        h2 {
            color: #1565c0;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin: 10px 0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-body {
            padding: 20px;
        }

        .status-resolved {
            color: #43a047;
            font-weight: bold;
        }

        .status-pending {
            color: #e53935;
            font-weight: bold;
        }

        .btn-resolve, .btn-delete {
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-resolve {
            background-color: #1e88e5;
            color: white;
        }

        .btn-resolve:hover {
            background-color: #1565c0;
        }

        .btn-delete {
            background-color: #e53935;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c62828;
        }

        .no-messages {
            color: #6c757d;
            font-size: 18px;
            text-align: center;
            margin-top: 50px;
        }

    </style>
</head>
<body>
<?php include 'admin_navbar.php'; // Include your admin navbar ?>

<div class="container">
    <h2>Contact Messages</h2>
    <div class="row">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $statusClass = $row['status'] == 'Resolved' ? 'status-resolved' : 'status-pending';
                echo "<div class='col-md-6'>
                        <div class='card'>
                            <div class='card-header'>
                                Message from: {$row['name']}
                            </div>
                            <div class='card-body'>
                                <p><strong>Email:</strong> {$row['email']}</p>
                                <p><strong>Subject:</strong> {$row['subject']}</p>
                                <p><strong>Message:</strong> {$row['message']}</p>
                                <p><strong>Date:</strong> " . date("F j, Y", strtotime($row['created_at'])) . "</p>
                                <p><strong>Status:</strong> <span class='{$statusClass}'>{$row['status']}</span></p>
                                <button class='btn btn-resolve' onclick='resolveMessage({$row['id']})'>Resolve</button>
                                <button class='btn btn-delete' onclick='deleteMessage({$row['id']})'>Delete</button>
                            </div>
                        </div>
                      </div>";
            }
        } else {
            echo "<div class='col-12'><p class='no-messages'>No messages found</p></div>";
        }
        ?>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function resolveMessage(id) {
        if (confirm('Are you sure you want to mark this message as resolved?')) {
            window.location.href = 'admin_contact_messages.php?resolve_id=' + id;
        }
    }

    function deleteMessage(id) {
        if (confirm('Are you sure you want to delete this message?')) {
            window.location.href = 'admin_contact_messages.php?delete_id=' + id;
        }
    }
</script>
</body>
</html>
<?php
} // End of else for checking if $result is valid
?>
