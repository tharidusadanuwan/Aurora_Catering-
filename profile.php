<?php
include 'dbconnect.php';
include 'header.php'; // starts session

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$user_sql = "SELECT * FROM tbl_user WHERE user_id='$user_id'";
$user_res = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_res);

// Fetch orders
$active_orders_sql = "SELECT * FROM tbl_order 
                      WHERE user_id='$user_id' 
                      AND status IN ('Ordered','Accepted','Ready','Deliver')
                      ORDER BY order_data DESC";
$active_orders_res = mysqli_query($conn, $active_orders_sql);

$completed_orders_sql = "SELECT * FROM tbl_order 
                         WHERE user_id='$user_id' 
                         AND status='Delivered'
                         ORDER BY order_data DESC";
$completed_orders_res = mysqli_query($conn, $completed_orders_sql);
?>


<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $user_id = $_SESSION['user_id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE tbl_user SET username='$username', Email='$email' WHERE user_id='$user_id'";
    mysqli_query($conn, $sql);

    $_SESSION['user'] = $username; // Update session username
    header("Location: profile.php?updated=success");
    exit;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foods</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>


<section class="hero-section">
<div class="container">
    <h2 class="text-center">Your Profile</h2>

    <!-- User Info -->
    <div class="profile-details">
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?> 
            <button onclick="openUpdateModal()">✎</button>
        </p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></p>
    </div>

    <!-- Update Modal -->
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeUpdateModal()">&times;</span>
            <h2>Update Profile</h2>
            <form method="POST" action="update_profile.php">
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                <input type="submit" name="update" value="Update" class="btn-form">
            </form>
        </div>
    </div>

    <div class="orders-list">

    <!-- Active Orders -->
    <h3>Active Orders</h3>
    <ul>
        <?php while($order = mysqli_fetch_assoc($active_orders_res)) { ?>
            <li>
                <a href="delivery.php?order_id=<?php echo $order['id']; ?>">
                    <?php echo htmlspecialchars($order['food']); ?> - <?php echo $order['status']; ?>
                </a>
            </li>
        <?php } ?>
    </ul>

    <!-- Completed Orders -->
    <h3>Completed Orders</h3>
    <ul class="completed">
        <?php while($order = mysqli_fetch_assoc($completed_orders_res)) { ?>
            <li>
                <?php echo htmlspecialchars($order['food']); ?> - <?php echo $order['status']; ?>
            </li>
        <?php } ?>
    </ul>

</div>

</div>
</section>

<!-- Footer Section Starts Here -->
    <?php include 'footer.php'; ?>
<!-- Footer Section Ends Here -->

<script>
function openUpdateModal() {
    document.getElementById('updateModal').style.display = 'block';
}
function closeUpdateModal() {
    document.getElementById('updateModal').style.display = 'none';
}
</script>

