<?php
include 'dbconnect.php';

// Pagination setup
$limit = 14; // foods per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// Get total number of foods
$total_sql = "SELECT COUNT(*) AS total FROM tbl_food WHERE active='Yes'";
$total_res = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_res);
$total_foods = $total_row['total'];

$total_pages = ceil($total_foods / $limit);

// Fetch foods for current page
$sql = "SELECT * FROM tbl_food WHERE active='Yes' LIMIT $offset, $limit";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foods</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Pagination CSS */
        .pagination {
            display: flex;
            justify-content: center;
            margin: 30px 0;
            list-style: none;
            padding: 0;
        }
        .pagination li {
            margin: 0 5px;
        }
        .pagination a {
            display: block;
            padding: 8px 12px;
            color: #fff;
            background-color: #f6a836;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .pagination a:hover {
            background-color: #d38717;
        }
        .pagination .active a {
            background-color: #d38717;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- Food Search Section -->
<section class="food-search text-center">
    <div class="container">
        <form action="food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>

<!-- FOOD MENU SECTION -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
        if(mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];
                ?>
                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php if($image_name != "") { ?>
                            <img src="admin/food_img/<?php echo $image_name; ?>" 
                                 alt="<?php echo htmlspecialchars($title); ?>" 
                                 class="img-responsive img-curve">
                        <?php } else { ?>
                            <img src="images/no-image.jpg" alt="No Image" class="img-responsive img-curve">
                        <?php } ?>
                    </div>
                    <div class="food-menu-desc">
                        <h4><?php echo htmlspecialchars($title); ?></h4>
                        <p class="food-price">Rs:<?php echo number_format($price, 2); ?></p>
                        <p class="food-detail"><?php echo htmlspecialchars($description); ?></p>
                        <br>
                        <a href="order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='text-center'>No foods available.</p>";
        }
        ?>

        <div class="clearfix"></div>

        <!-- Pagination -->
        <ul class="pagination">
            <?php if($page > 1){ ?>
                <li><a href="?page=<?php echo $page - 1; ?>">...Prev</a></li>
            <?php } ?>

            <?php for($i = 1; $i <= $total_pages; $i++){ ?>
                <li class="<?php if($i == $page) echo 'active'; ?>">
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>

            <?php if($page < $total_pages){ ?>
                <li><a href="?page=<?php echo $page + 1; ?>">Next>></a></li>
            <?php } ?>
        </ul>

    </div>
</section>
<!-- FOOD MENU SECTION ENDS -->

<?php include 'footer.php'; ?>

</body>
</html>
