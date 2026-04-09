<?php
include 'dbconnect.php';
include 'header.php'; // header.php handles session_start()

/* ================= CHECK LOGIN ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?login=required");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= GET USER ================= */
$user_sql = "SELECT username, Email FROM tbl_user WHERE user_id='$user_id'";
$user_res = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_res);

/* ================= GET FOOD ================= */
if (!isset($_GET['food_id'])) {
    header("Location: index.php");
    exit;
}

$food_id = $_GET['food_id'];
$food_sql = "SELECT * FROM tbl_food WHERE id='$food_id'";
$food_res = mysqli_query($conn, $food_sql);

if (mysqli_num_rows($food_res) != 1) {
    header("Location: index.php");
    exit;
}

$food = mysqli_fetch_assoc($food_res);

// Correct column name
$title = $food['title'];
$price = $food['price'];
$image_name = isset($food['image_name']) ? $food['image_name'] : "";

/* ================= PLACE ORDER ================= */
if (isset($_POST['submit'])) {
    $qty = (int)$_POST['qty'];
    $total = $price * $qty;

    $customer_contact = $_POST['contact'];
    $customer_address = $_POST['address'];

    $order_date = date("Y-m-d H:i:s");
    $status = "Ordered";

    $sql = "INSERT INTO tbl_order
        (food, price, qty, total, order_data, status, customer_contact, customer_address, user_id)
        VALUES
        ('$title', '$price', '$qty', '$total', '$order_date', '$status', '$customer_contact', '$customer_address', '$user_id')";

    $res = mysqli_query($conn, $sql);
    
    if ($res) {
        $order_id = mysqli_insert_id($conn); // Get the last inserted order ID
        header("Location: delivery.php?order_id=$order_id"); // Pass order_id
    exit;} 
    else {
    die("Order Failed: " . mysqli_error($conn));
}


}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Food</title>
    <link rel="stylesheet" href="css/order.css"> <!-- Load your CSS -->
</head>
<body>


<section class="hero-section">
 
<section class="food-search">
    <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

    <form method="POST" class="order">
        <fieldset>
            <legend>Selected Food</legend>

            <div class="food-menu-img">
                <?php if ($image_name != "") { ?>
                    <img src="admin/food_img/<?php echo $image_name; ?>" class="img-responsive img-curve">
                <?php } ?>
            </div>

            <div class="food-menu-desc">
                <h3><?php echo htmlspecialchars($title); ?></h3>
                <p class="food-price">Rs:<?php echo number_format($price, 2); ?></p>

                <div class="order-label">Quantity</div>
                <input type="number" name="qty" class="input-responsive" value="1" min="1" required>
            </div>

            <div class="clearfix"></div>
        </fieldset>

        <fieldset>
            <legend>Delivery Details</legend>

            <div class="order-label">Full Name</div>
            <input type="text" name="full-name" class="input-responsive" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>

            <div class="order-label">Email</div>
            <input type="email" name="email" class="input-responsive" value="<?php echo htmlspecialchars($user['Email']); ?>" readonly>

            <div class="order-label">Phone Number</div>
            <input type="tel" name="contact" class="input-responsive" required>


            <div class="order-label">Address</div>
            <textarea name="address" rows="6" class="input-responsive" required></textarea>

            <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
        </fieldset>
    </form>
</section>
</section>

<!-- Footer Section Starts Here -->
    <?php include 'footer.php'; ?>
<!-- Footer Section Ends Here -->

</body>
</html>


