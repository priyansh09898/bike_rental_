<?php
session_start();
include 'config.php';

// Get order IDs from URL
$order_ids_param = $_GET['order_ids'] ?? '';
$order_ids = explode(',', $order_ids_param);
$order_ids = array_map('intval', $order_ids);
$order_ids = array_filter($order_ids);

if (empty($order_ids)) {
    header("Location: user_dashboard.php");
    exit;
}

// Fetch order details
$placeholders = str_repeat('?,', count($order_ids) - 1) . '?';
$sql = "SELECT o.*, b.name as bike_name, b.price 
        FROM orders o 
        JOIN bikes b ON o.bike_id = b.id 
        WHERE o.id IN ($placeholders) 
        ORDER BY o.id";
$stmt = $conn->prepare($sql);
$stmt->bind_param(str_repeat('i', count($order_ids)), ...$order_ids);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_amount = array_sum(array_column($orders, 'total'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Bike Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f7ff, #eaf3ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 50px;
        }
        .success-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .success-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .success-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .order-details {
            padding: 30px;
        }
        .order-item {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: #f8f9fa;
        }
        .total-section {
            background: #e3f2fd;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.3);
            color: white;
        }
        
        /* Star Rating Styles */
        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            margin: 10px 0;
        }
        
        .rating-input input[type="radio"] {
            display: none;
        }
        
        .rating-input label.star {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
            margin: 0 2px;
        }
        
        .rating-input input[type="radio"]:checked ~ label.star,
        .rating-input label.star:hover,
        .rating-input label.star:hover ~ label.star {
            color: #ffc107;
        }
        
        .rating-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
        }
        
        .rating-section h4 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #ff8c00);
            border: none;
            color: white;
            font-weight: 600;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #ff8c00, #ff6b00);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-container">
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Payment Successful!</h1>
                <p class="mb-0">Your order has been confirmed and payment processed successfully.</p>
            </div>
            
            <div class="order-details">
                <h3 class="mb-4">
                    <i class="fas fa-receipt text-primary"></i> Order Details
                </h3>
                
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-1"><?php echo htmlspecialchars($order['bike_name']); ?></h5>
                                <p class="mb-1 text-muted">
                                    <i class="fas fa-calendar"></i> 
                                    <?php echo date('M d, Y', strtotime($order['start_date'])); ?> - 
                                    <?php echo date('M d, Y', strtotime($order['end_date'])); ?>
                                </p>
                                <p class="mb-1 text-muted">
                                    <i class="fas fa-clock"></i> 
                                    <?php echo $order['days']; ?> day(s) | 
                                    <i class="fas fa-box"></i> 
                                    Qty: <?php echo $order['quantity']; ?>
                                </p>
                                <p class="mb-0 text-muted">
                                    <i class="fas fa-map-marker-alt"></i> 
                                    <?php echo htmlspecialchars($order['address']); ?>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <h5 class="text-success mb-0">₹<?php echo number_format($order['total']); ?></h5>
                                <small class="text-muted">Order #<?php echo $order['id']; ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="total-section">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="mb-0">Total Amount Paid</h4>
                        </div>
                        <div class="col-md-4 text-end">
                            <h3 class="text-primary mb-0">₹<?php echo number_format($total_amount); ?></h3>
                        </div>
                    </div>
                </div>
                
                <!-- Rating and Review Section -->
                <div class="rating-section mt-4">
                    <hr>
                    <h4 class="mb-3">
                        <i class="fas fa-star text-warning"></i> Rate Your Experience
                    </h4>
                    <p class="text-muted">Help us improve by sharing your feedback about your bike rental experience.</p>
                    
                    <form id="ratingForm" method="POST" action="save_review.php">
                        <input type="hidden" name="order_ids" value="<?php echo implode(',', $order_ids); ?>">
                        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Overall Rating</label>
                                    <div class="rating-input">
                                        <input type="radio" name="rating" value="5" id="star5" required>
                                        <label for="star5" class="star">★</label>
                                        <input type="radio" name="rating" value="4" id="star4">
                                        <label for="star4" class="star">★</label>
                                        <input type="radio" name="rating" value="3" id="star3">
                                        <label for="star3" class="star">★</label>
                                        <input type="radio" name="rating" value="2" id="star2">
                                        <label for="star2" class="star">★</label>
                                        <input type="radio" name="rating" value="1" id="star1">
                                        <label for="star1" class="star">★</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Bike Quality</label>
                                    <div class="rating-input">
                                        <input type="radio" name="bike_quality" value="5" id="bike5" required>
                                        <label for="bike5" class="star">★</label>
                                        <input type="radio" name="bike_quality" value="4" id="bike4">
                                        <label for="bike4" class="star">★</label>
                                        <input type="radio" name="bike_quality" value="3" id="bike3">
                                        <label for="bike3" class="star">★</label>
                                        <input type="radio" name="bike_quality" value="2" id="bike2">
                                        <label for="bike2" class="star">★</label>
                                        <input type="radio" name="bike_quality" value="1" id="bike1">
                                        <label for="bike1" class="star">★</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Service Quality</label>
                                    <div class="rating-input">
                                        <input type="radio" name="service_quality" value="5" id="service5" required>
                                        <label for="service5" class="star">★</label>
                                        <input type="radio" name="service_quality" value="4" id="service4">
                                        <label for="service4" class="star">★</label>
                                        <input type="radio" name="service_quality" value="3" id="service3">
                                        <label for="service3" class="star">★</label>
                                        <input type="radio" name="service_quality" value="2" id="service2">
                                        <label for="service2" class="star">★</label>
                                        <input type="radio" name="service_quality" value="1" id="service1">
                                        <label for="service1" class="star">★</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Value for Money</label>
                                    <div class="rating-input">
                                        <input type="radio" name="value_money" value="5" id="value5" required>
                                        <label for="value5" class="star">★</label>
                                        <input type="radio" name="value_money" value="4" id="value4">
                                        <label for="value4" class="star">★</label>
                                        <input type="radio" name="value_money" value="3" id="value3">
                                        <label for="value3" class="star">★</label>
                                        <input type="radio" name="value_money" value="2" id="value2">
                                        <label for="value2" class="star">★</label>
                                        <input type="radio" name="value_money" value="1" id="value1">
                                        <label for="value1" class="star">★</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="review" class="form-label">Your Review</label>
                            <textarea class="form-control" id="review" name="review" rows="4" 
                                      placeholder="Tell us about your experience with our bike rental service..." required></textarea>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-warning me-3">
                                <i class="fas fa-star"></i> Submit Review
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="skipReview()">
                                <i class="fas fa-skip-forward"></i> Skip for Now
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="text-center mt-4">
                    <a href="user_dashboard.php" class="btn btn-custom me-3">
                        <i class="fas fa-home"></i> Back to Dashboard
                    </a>
                    <a href="user_order_history.php" class="btn btn-outline-primary">
                        <i class="fas fa-history"></i> View Order History
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Star rating functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add click event listeners to all star inputs
            const starInputs = document.querySelectorAll('.rating-input input[type="radio"]');
            starInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const ratingGroup = this.name;
                    const ratingValue = this.value;
                    
                    // Update the visual feedback
                    const labels = document.querySelectorAll(`input[name="${ratingGroup}"] + label`);
                    labels.forEach((label, index) => {
                        if (index < ratingValue) {
                            label.style.color = '#ffc107';
                        } else {
                            label.style.color = '#ddd';
                        }
                    });
                });
            });
        });
        
        // Skip review functionality
        function skipReview() {
            if (confirm('Are you sure you want to skip the review? You can always leave a review later from your order history.')) {
                // Hide the rating section
                document.querySelector('.rating-section').style.display = 'none';
                
                // Show a thank you message
                const skipMessage = document.createElement('div');
                skipMessage.className = 'alert alert-info text-center mt-3';
                skipMessage.innerHTML = '<i class="fas fa-info-circle"></i> Thank you for your order! You can leave a review anytime from your order history.';
                document.querySelector('.rating-section').parentNode.insertBefore(skipMessage, document.querySelector('.rating-section').nextSibling);
            }
        }
        
        // Form submission with loading state
        document.getElementById('ratingForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            submitBtn.disabled = true;
            
            // Re-enable button after 3 seconds (in case of error)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    </script>
</body>
</html>
