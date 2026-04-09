<?php
include 'dbconnect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Search</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<!-- FOOD SEARCH TITLE SECTION -->
<section class="food-search text-center">
    <div class="container">

        <?php
        if (isset($_POST['search'])) {
            $search = mysqli_real_escape_string($conn, $_POST['search']);
        } else {
            header("location:index.php");
            exit();
        }
        ?>

        <h2 class="text-white">
            Foods on Your Search <a href="#" class="text-white">"<?php echo htmlspecialchars($search); ?>"</a>
        </h2>

    </div>
</section>
<!-- FOOD SEARCH TITLE ENDS -->

<!-- FOOD MENU SECTION -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
        $sql = "SELECT * FROM tbl_food 
                WHERE active='Yes' 
                AND (title LIKE '%$search%' OR description LIKE '%$search%')";

        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];
                ?>

                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php if ($image_name != "") { ?>
                            <img src="admin/food_img/<?php echo $image_name; ?>" 
                                 alt="<?php echo htmlspecialchars($title); ?>" 
                                 class="img-responsive img-curve">
                        <?php } else { ?>
                            <img src="images/no-image.jpg" 
                                 alt="No Image" 
                                 class="img-responsive img-curve">
                        <?php } ?>
                    </div>

                    <div class="food-menu-desc">
                        <h4><?php echo htmlspecialchars($title); ?></h4>
                        <p class="food-price">$<?php echo number_format($price, 2); ?></p>
                        <p class="food-detail">
                            <?php echo htmlspecialchars($description); ?>
                        </p>
                        <br>

                        <a href="order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">
                            Order Now
                        </a>
                    </div>
                </div>

                <?php
            }
        } else {
            echo "<p class='text-center'>No food found.</p>";
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>
<!-- FOOD MENU SECTION ENDS -->

<!-- SOCIAL SECTION -->
<section class="social">
    <div class="container text-center">
        <ul>
            <li><a href="#"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png"/></a></li>
            <li><a href="#"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png"/></a></li>
            <li><a href="#"><img src="https://img.icons8.com/fluent/48/000000/twitter.png"/></a></li>
        </ul>
    </div>
</section>


<!-- Footer Section Starts Here -->
    <?php include 'footer.php'; ?>
<!-- Footer Section Ends Here -->

</body>
</html>
