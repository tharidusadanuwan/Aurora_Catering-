<?php
include 'dbconnect.php'; // Connect to database
?>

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
    
    <?php include 'header.php'; ?>

    <!-- Categories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Foods</h2>

            <?php
            // Fetch categories from tbl_category where active = 'Yes'
            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
            $res = mysqli_query($conn, $sql);

            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    ?>
                    <a href="category-foods.php?category_id=<?= $id; ?>">
                        <div class="box-3 float-container">
                            <?php if($image_name != "") { ?>
                                <img src="admin/category_img/<?= $image_name; ?>" alt="<?= $title; ?>" class="img-responsive img-curve">
                            <?php } else { ?>
                                <div style="width:100%; height:150px; background:#ccc; display:flex; align-items:center; justify-content:center;">
                                    Image not available
                                </div>
                            <?php } ?>
                            <h3 class="float-text text-white"><?= $title; ?></h3>
                        </div>
                    </a>
                    <?php
                }
            } else {
                echo "<p class='text-center'>No categories found.</p>";
            }
            ?>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->

    <!-- Social Section Starts Here -->
    <section class="social">
        <div class="container text-center">
            <ul>
                <li>
                    <a href="#"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png"/></a>
                </li>
                <li>
                    <a href="#"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png"/></a>
                </li>
                <li>
                    <a href="#"><img src="https://img.icons8.com/fluent/48/000000/twitter.png"/></a>
                </li>
            </ul>
        </div>
    </section>
    <!-- Social Section Ends Here -->

    <!-- Footer Section Starts Here -->
    <?php include 'footer.php'; ?>
    <!-- Footer Section Ends Here -->

</body>
</html>
