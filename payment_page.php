<?php
session_start();
include 'config.php';

// Handle both single order_id and multiple order_ids
if (isset($_GET['order_ids'])) {

    $order_ids = explode(',', $_GET['order_ids']);
    $order_ids = array_map('intval', $order_ids);
    $order_ids = array_filter($order_ids);

    if (empty($order_ids)) {
        header("Location: user_checkout.php");
        exit;
    }

    $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

    $sql = "SELECT SUM(total_price) AS total_amount
            FROM orders
            WHERE id IN ($placeholders)";

    $stmt = $conn->prepare($sql);

    $types = str_repeat('i', count($order_ids));
    $stmt->bind_param($types, ...$order_ids);

    $stmt->execute();
    $result = $stmt->get_result();
    $order_data = $result->fetch_assoc();
    $stmt->close();

    $total_amount = $order_data['total_amount'];
    $order_id = $order_ids[0];

} elseif (isset($_GET['order_id'])) {

    $order_id = intval($_GET['order_id']);
    $order_ids = [$order_id];

    $sql = "SELECT total_price FROM orders WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    $stmt->close();

    if (!$order) {
        die("Invalid Order ID");
    }

    $total_amount = $order['total_price'];

} else {

    header("Location: user_checkout.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Page</title>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        body{
            font-family:'Segoe UI',sans-serif;
            background:#f2f2f2;
            margin:0;
            padding:0;
        }

        .container{
            max-width:450px;
            background:#fff;
            margin:80px auto;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 15px rgba(0,0,0,0.2);
            text-align:center;
        }

        h2{
            color:#333;
        }

        .order-id{
            font-weight:bold;
            color:#007bff;
        }

        button{
            background:#28a745;
            color:white;
            border:none;
            padding:12px 20px;
            font-size:16px;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#218838;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Complete Payment</h2>

    <?php if(count($order_ids) > 1): ?>

        <p>
            Orders:
            <span class="order-id">
                #<?php echo implode(', #', $order_ids); ?>
            </span>
        </p>

        <p>
            <small>
                (<?php echo count($order_ids); ?> separate orders)
            </small>
        </p>

    <?php else: ?>

        <p>
            Order ID:
            <span class="order-id">
                #<?php echo $order_id; ?>
            </span>
        </p>

    <?php endif; ?>

    <p>
        Total Amount:
        <strong>₹<?php echo number_format($total_amount, 2); ?></strong>
    </p>

    <button id="payBtn">Pay Now</button>

</div>

<script>

document.getElementById('payBtn').onclick = function(e){

    var options = {

        "key": "rzp_test_RNpjOymizo1cST",

        "amount": "<?php echo ($total_amount * 100); ?>",

        "currency": "INR",

        "name": "Bike Rental",

        "description": "Order Payment",

        "handler": function (response){

            var form = document.createElement('form');

            form.method = 'POST';

            form.action = 'thankyou.php';

            var inputs = {

                razorpay_payment_id: response.razorpay_payment_id,

                razorpay_order_id: response.razorpay_order_id || '',

                razorpay_signature: response.razorpay_signature || '',

                order_ids: "<?php echo implode(',', $order_ids); ?>"
            };

            for (var key in inputs) {

                var input = document.createElement('input');

                input.type = 'hidden';

                input.name = key;

                input.value = inputs[key];

                form.appendChild(input);
            }

            document.body.appendChild(form);

            form.submit();
        },

        "prefill": {
            "name": "Customer",
            "email": "customer@example.com",
            "contact": "9999999999"
        },

        "theme": {
            "color": "#28a745"
        }
    };

    var rzp1 = new Razorpay(options);

    rzp1.open();

    e.preventDefault();
};

</script>

</body>
</html>