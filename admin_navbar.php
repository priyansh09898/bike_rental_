<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Navbar</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        /* Custom CSS for Admin Navbar */
        .navbar {
            padding: 0.5rem 1rem; /* Consistent padding */
            background: linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(0,123,255,1) 100%); /* Gradient background */
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .navbar-brand {
            font-size: 1.1rem; /* Consistent font size */
            font-weight: bold;
            color: #f8f9fa; /* Light color for brand */
        }

        .navbar-nav .nav-link {
            font-size: 0.9rem; /* Consistent font size */
            padding: 0.5rem 1rem; /* Consistent padding */
            color: #f8f9fa;
            position: relative;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: #007bff; /* Highlight color */
            transition: width 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff; /* Highlight color */
        }

        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        .btn-danger {
            font-size: 0.9rem; /* Consistent font size */
            padding: 0.5rem 1rem; /* Consistent padding */
            border-radius: 0.25rem;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            color: #f8f9fa;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .navbar-toggler {
            border: none;
        }

        .navbar-toggler-icon {
            background-image: url('data:image/svg+xml;charset=utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 24 24"><path d="M3 12h18M3 6h18M3 18h18"/></svg>'); /* Custom SVG icon */
        }

        /* Custom CSS for aligning login button */
        .navbar-nav.ml-auto {
            margin-left: auto;
        }

        .navbar-nav .nav-item form {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <a class="navbar-brand" href="admin_dashboard.php">
            <img src="images/AD1.png" alt="Logo" style="height: 30px; width: auto;">
                    BIKE RENTAL 
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="admin_dashboard.php" aria-label="Dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_manage_user.php" aria-label="Manage Users">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_manage_orders.php" aria-label="Manage Orders">
                        <i class="fas fa-box"></i> Manage Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_bike_data.php" aria-label="Manage Bikes">
                        <i class="fas fa-bicycle"></i> Manage Bikes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_reports.php" aria-label="Reports">
                        <i class="fas fa-chart-line"></i> Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_contact_messages.php" aria-label="Contact Us">
                        <i class="fas fa-envelope"></i> Contact Messages
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_rating_reviews.php" aria-label="Contact Us">
                        <i class="fas fa-envelope"></i> Ratings & Reviews
                    </a>
                </li>

                
            </ul>
            <!-- Align logout to the right -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <form action="logout.php" method="post">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
