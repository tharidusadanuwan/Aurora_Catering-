<?php
include 'dbconnect.php';
include 'header.php';


/* ================= LOGIN CHECK ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= GET ORDER ================= */
if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = (int)$_GET['order_id'];

$sql = "SELECT * FROM tbl_order WHERE id='$order_id' AND user_id='$user_id'";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) != 1) {
    echo "Order not found!";
    exit;
}

$order = mysqli_fetch_assoc($res);

/* Map Uber-like status positions */
$status_arr = ["Ordered", "Accepted", "Ready", "Deliver", "Delivered"];
$current_status = $order['status'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delivery Status</title>
<link rel="stylesheet" href="css/order.css">
<style>
.status-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 30px 0;
    position: relative;
}

/* Order Details Box */
.order-details {
    background-color: #181818;
    padding: 2%;
    margin-bottom: 3%;
    border-radius: 10px;
}

/* Text styling */
.order-details p {
    margin-bottom: 1.2%;
    font-size: 1.05rem;
    color: #ffffff;
}

/* Highlight labels */
.order-details strong {
    color: #f6a836;
}


.status-step {
    text-align: center;
    flex: 1;
    position: relative;
}

.status-step::after {
    content: '';
    position: absolute;
    top: 15px;
    left: 50%;
    width: 100%;
    height: 4px;
    background: #ccc;
    z-index: -1;
}

.status-step:first-child::after { width: 50%; left: 50%; }
.status-step:last-child::after { width: 50%; left: 0; }

.status-circle {
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background: #ccc;
    margin: 0 auto 5px;
    position: relative;
    z-index: 1;
}

.status-step.active .status-circle {
    background: #f6a836;
}

.status-step span {
    display: block;
    font-weight: normal;
    margin-top: 5px;
}

.status-step.active span {
    font-weight: bold;
    color: #f6a836;
}

.status-step:first-child::before { width: 50%; left: 50%; }
.status-step:last-child::before { width: 50%; left: 0; }
.status-step.active span { color: #f6a836; font-weight: bold; }
</style>
</head>
<body>


<section class="hero-section">
<div class="container">
    <h2 class="text-center">Your Order Status</h2>
    <div class="order-details">
    <p><strong>Food:</strong> <?php echo htmlspecialchars($order['food']); ?></p>
    <p><strong>Quantity:</strong> <?php echo $order['qty']; ?></p>
    <p><strong>Total:</strong> $<?php echo number_format($order['total'], 2); ?></p>
</div>


    <!-- Uber-like status bar -->
     <div class="status-bar">
        <?php foreach($status_arr as $status): 
        $active = array_search($current_status, $status_arr) >= array_search($status, $status_arr);
        ?>
        <div class="status-step <?php echo $active ? 'active' : ''; ?>">
        <div class="status-circle"></div>
        <span><?php echo $status; ?></span>
    </div>
    <?php endforeach; ?>
</div>


    <!-- Map placeholder -->
    <div id="map" style="width:100%;height:300px;background:#eee;text-align:center;line-height:300px;">
        Google Map Here
    </div>
</div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
