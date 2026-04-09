<?php
session_start();
include 'dbconnect.php';

$error = '';
if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username already exists
    $check = "SELECT * FROM tbl_admin WHERE username='$username'";
    $res = mysqli_query($conn, $check);

    if (mysqli_num_rows($res) == 0) {
        $sql = "INSERT INTO tbl_admin (full_name, username, password)
                VALUES ('$full_name', '$username', '$password')";
        mysqli_query($conn, $sql);

        $_SESSION['admin'] = $username;

        // ✅ Redirect to index.php BEFORE any HTML output
        header("Location: index.php");
        exit();
    } else {
        $error = "Username already exists.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Register</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-form-container">
    <h2>Admin Register</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="register" value="Register" class="btn-admin">
    </form>
    <p style="margin-top: 15px;">Already have an account? <a href="admin_login.php">Login</a></p>
</div>

</body>
</html>
