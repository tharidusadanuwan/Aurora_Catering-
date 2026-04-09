<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>

    <!-- Link our CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <section class="hero-section">
    
 <?php include 'header.php'; ?>


    <!-- Food Search Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            <h3 class="text-center text-white">Aurora Catering</h3>
            <h4 class="text-center text-white">Where Every Bite Feels Like Home.</h4>
            <form action="food-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>
        </div>
    </section>
    <!-- Food Search Section Ends Here -->

</section>

    <?php
include 'dbconnect.php'; // connect to database
?>



<!-- Categories Section Starts Here -->
<section class="food-categories">
    <div class="container text-center">
        <h2 class="food-categories-title">Explore Foods</h2>
    </div>

    <div class="categories-wrapper">
        <!-- Left arrow -->
        <button class="scroll-btn left-btn" onclick="scrollCategories('left')">&#10094;</button>

        <!-- Scrollable container -->
        <div class="food-categories-scroll">
            <?php
            $sql = "SELECT * FROM tbl_category WHERE active='Yes' LIMIT 7";
            $res = mysqli_query($conn, $sql);

            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    ?>
                    <a href="category-foods.php?category_id=<?= $id; ?>">
                        <div class="food-category-box">
                            <?php if($image_name != "") { ?>
                                <img src="admin/category_img/<?= $image_name; ?>" alt="<?= $title; ?>" class="img-responsive img-curve">
                            <?php } else { ?>
                                <div style="width:100%; height:150px; background:#ccc; display:flex; align-items:center; justify-content:center;">
                                    Image not available
                                </div>
                            <?php } ?>
                            <h3 class="food-category-title"><?= $title; ?></h3>
                        </div>
                    </a>
                    <?php
                }
            }
            ?>
        </div>

        <!-- Right arrow -->
        <button class="scroll-btn right-btn" onclick="scrollCategories('right')">&#10095;</button>
    </div>
</section>
<!-- Categories Section Ends Here -->





   <!-- Food Menu Section Starts Here -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
// Fetch only 10 active foods from database
$res = mysqli_query($conn, "SELECT * FROM tbl_food WHERE active='Yes' LIMIT 10");

if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <div class="food-menu-box">
            <div class="food-menu-img">
                <?php if (!empty($row['image_name'])) { ?>
                    <img src="admin/food_img/<?= $row['image_name'] ?>" alt="<?= htmlspecialchars($row['title']) ?>" class="img-responsive img-curve">
                <?php } else { ?>
                    <img src="images/no-image.jpg" alt="No Image" class="img-responsive img-curve">
                <?php } ?>
            </div>

            <div class="food-menu-desc">
                <h4><?= htmlspecialchars($row['title']) ?></h4>
                <p class="food-price">Rs:<?= number_format($row['price'], 2) ?></p>
                <p class="food-detail">
                    <?= htmlspecialchars($row['description']) ?>
                </p>
                <br>

                <a href="order.php?food_id=<?= $row['id'] ?>" class="btn btn-primary">Order Now</a>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p class='text-center'>No food available.</p>";
}
?>

        ?>

        <div class="clearfix"></div>

        <p class="text-center">
            <a href="foods.php">See All Foods</a>
        </p>
    </div>
</section>
<!-- Food Menu Section Ends Here -->

    <!-- social Section Starts Here -->
    <section class="social">
        <div class="container text-center">
            <ul>
                <li>
                    <a href="
                    #"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png"/></a>                </li>
                <li>
                    <a href="#"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png"/></a>
                </li>
                <li>
                    <a href="#"><img src="https://img.icons8.com/fluent/48/000000/twitter.png"/></a>
                </li>
            </ul>
        </div>
    </section>
    <!-- social Section Ends Here -->


<!-- Footer Section Starts Here -->
    <?php include 'footer.php'; ?>
<!-- Footer Section Ends Here -->


<script>
function openLogin() {
    document.getElementById("loginModal").style.display = "block";
}
function closeLogin() {
    document.getElementById("loginModal").style.display = "none";
}

function openRegister() {
    document.getElementById("registerModal").style.display = "block";
}
function closeRegister() {
    document.getElementById("registerModal").style.display = "none";
}

// Center categories on page load
document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.food-categories-scroll');
    const scrollWidth = container.scrollWidth;
    const clientWidth = container.clientWidth;

    // Scroll to center
    container.scrollLeft = (scrollWidth - clientWidth) / 2;
});

// Arrow scroll function
function scrollCategories(direction) {
    const container = document.querySelector('.food-categories-scroll');
    const scrollAmount = 220; // adjust based on box width + gap

    if(direction === 'left') {
        container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    } else {
        container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    }
}


</script>
     

</body>
</html>