<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard Navbar</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        .navbar {
            padding: 0.75rem 1rem;
            background: linear-gradient(90deg, rgba(0,123,255,1) 0%, rgba(0,0,0,1) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .navbar-brand {
            font-size: 1.25rem;
            font-weight: bold;
            color: #f8f9fa;
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 40px; /* Adjust the height as needed */
            margin-right: 10px; /* Space between the logo and the text */
        }

        .navbar-nav .nav-link {
            font-size: 0.9rem;
            padding: 0.75rem 1rem;
            color: #f8f9fa;
            position: relative;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link.active {
            color: #007bff;
        }

        .navbar-nav .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: #007bff;
            transition: width 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff;
        }

        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        .navbar-toggler {
            border: none;
        }

        .navbar-toggler-icon {
            background-image: url('data:image/svg+xml;charset=utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 24 24"><path d="M3 12h18M3 6h18M3 18h18"/></svg>');
        }

        /* Navbar Profile Dropdown Styling */
        .navbar-nav .dropdown-toggle {
            font-size: 0.9rem;
            padding: 0.75rem 1rem;
            color: #f8f9fa;
            transition: color 0.3s ease;
        }

        .navbar-nav .dropdown-toggle:hover {
            color: #007bff; /* Highlight color */
        }

        .dropdown-menu {
            background: linear-gradient(90deg, rgba(0,123,255,1) 0%, rgba(0,0,0,1) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
            border: none; /* Remove default border */
        }

        .dropdown-menu .dropdown-item {
            color: #f8f9fa;
            padding: 0.5rem 1rem;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: rgba(0, 0, 0, 0.8); /* Darker shade for hover effect */
            color: #ffffff; /* White text on hover */
        }

        .dropdown-divider {
            border-top: 1px solid #6c757d; /* Divider color */
        }

        .dropdown-item form {
            margin: 0;
        }

        .dropdown-item button {
            width: 100%;
            text-align: left;
            padding: 0.5rem 1rem;
            background: none;
            border: none;
            color: #f8f9fa;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .dropdown-item button:hover {
            background-color: #007bff;
            color: #ffffff;
        }

        /* Style for the dropdown menu */
        .navbar-nav .dropdown-menu {
            background-color: rgba(0, 123, 255, 1); /* Same as the navbar background */
            border: none; /* Remove default border */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Add a subtle shadow */
            transition: background-color 0.3s ease;
        }

        /* Adjust dropdown menu positioning for mobile view */
        .navbar-collapse {
            flex-grow: 0;
        }

        /* Ensure the navbar toggler button is visible */
        .navbar-toggler {
            display: block;
        }

    </style>
    <link rel="stylesheet" href="user_dashboard.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <a class="navbar-brand" href="user_home.php">
            <img src="images/AD1.png" alt="Logo">
            BIKE RANTAL
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="userNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

            </ul>
            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                    <a class="nav-link" href="user_dashboard.php" data-bs-toggle="tooltip" title="Home">
                        <i class="fas fa-bicycle"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user_wishlist.php" data-bs-toggle="tooltip" title="View Wishlist">
                        <i class="fas fa-heart"></i> View Wishlist
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="user_order_history.php" data-bs-toggle="tooltip" title="View Orders">
                        <i class="fas fa-box"></i> View Orders
                    </a>
                    <li class="nav-item"><a class="nav-link" href="offers.php">Offers</a></li>
                </li>
                    <li class="nav-item">
                    <a class="nav-link" href="user_cart.php" data-bs-toggle="tooltip" title="View Cart">
                    <i class="fas fa-shopping-cart"></i> View Cart
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-toggle="tooltip" title="Profile">
                        <i class="fas fa-user"></i> Profile
                    </a>
                    

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="user_profile_update.php">Update Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="user_logout.php" method="post">
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
    <!-- Enable tooltips -->
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>

    

</body>
</html>
