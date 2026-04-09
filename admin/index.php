<?php
session_start();
include 'dbconnect.php';

// Redirect if admin not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Determine which page to include
$page = 'dashboard.php'; // default page
if (isset($_GET['page'])) {
    $allowed_pages = ['category', 'food', 'order', 'user', 'admin'];
    if (in_array($_GET['page'], $allowed_pages)) {
        $page = $_GET['page'] . '.php';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <!-- HEADER -->
<?php include 'header.php'; ?>
<div class="admin-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="index.php?page=category">Category</a></li>
            <li><a href="index.php?page=food">Food</a></li>
            <li><a href="index.php?page=order">Order</a></li>
            <li><a href="index.php?page=user">User</a></li>
            <li><a href="index.php?page=admin">Admin</a></li>
            <li><a href="admin_login.php" class="logout">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php include $page; ?>
    </div>

</div>
</body>
</html>

