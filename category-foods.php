<?php
include 'dbconnect.php';

// Check category id
if (!isset($_GET['category_id'])) {
    header("Location: index.php");
    exit;
}

$category_id = $_GET['category_id'];

// Get category title
$cat_sql = "SELECT title FROM tbl_category WHERE id='$category_id'";
$cat_res = mysqli_query($conn, $cat_sql);

if (mysqli_num_rows($cat_res) == 0) {
    header("Location: index.php");
    exit;
}

$cat_row = mysqli_fetch_assoc($cat_res);
$category_title = $cat_row['title'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category_title); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<!-- CATEGORY HEADER -->
<section class="food-search text-center">
    <div class="container">
        <h2>Foods on <a class="text-white">"<?php echo htmlspecialchars($category_title); ?>"</a></h2>
    </div>
</section>

<!-- FOOD MENU -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
        $sql = "SELECT * FROM tbl_food 
                WHERE category_id='$category_id' AND active='Yes'";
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
            echo "<p class='text-center'>No foods available in this category.</p>";
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>

<!-- SOCIAL -->
<section class="social">
    <div class="container text-center">
        <ul>
            <li><a href="#"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png"/></a></li>
            <li><a href="#"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png"/></a></li>
            <li><a href="#"><img src="https://img.icons8.com/fluent/48/000000/twitter.png"/></a></li>
        </ul>
    </div>
</section>

<!-- FOOTER -->
<?php include 'footer.php'; ?>

</body>
</html>
