<?php
session_start();   // Only once at the top
include 'dbconnect.php';

/* ===================== REGISTER LOGIC ================= */
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = "SELECT * FROM tbl_user WHERE Email='$email'";
    $res = mysqli_query($conn, $check);

    if (mysqli_num_rows($res) == 0) {
        $sql = "INSERT INTO tbl_user (username, Email, password)
                VALUES ('$username', '$email', '$password')";
        mysqli_query($conn, $sql);
        $_SESSION['user'] = $username;
    }
}

/* ===================== LOGIN LOGIC ================= */
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM tbl_user WHERE Email='$email'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            $_SESSION['user_id'] = $row['user_id']; // Correct placement
        }
    }
}
?>




<!-- ================= NAVBAR ================= -->
<section class="navbar">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <img src="images/logo.png" class="img-responsive">
            </a>
        </div>

        <div class="menu text-right">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="foods.php">Foods</a></li>
                <li><a href="contact.php">Contact</a></li>

                <?php if (isset($_SESSION['user'])) { ?>
                    <li><a href="profile.php"><strong>Hi, <?php echo $_SESSION['user']; ?></strong></a></li>
                    <li><a href="logout.php" class="btn-login">Logout</a></li>
                    <?php } else { ?>
                        <li><button class="btn-login" onclick="openLogin()">Login</button></li>
                        <li><button class="btn-login" onclick="openRegister()">Register</button></li>
                <?php } ?>

            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
</section>

<!-- ================= LOGIN MODAL ================= -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeLogin()">&times;</span>
        <h2>Login</h2>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="login" value="Login" class="btn-form">
        </form>
    </div>
</div>

<!-- ================= REGISTER MODAL ================= -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeRegister()">&times;</span>
        <h2>Register</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="register" value="Register" class="btn-form">
        </form>
    </div>
</div>

</body>
</html>