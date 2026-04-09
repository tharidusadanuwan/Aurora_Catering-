<?php
include 'dbconnect.php';

/* ================= ADD FOOD ================= */
if (isset($_POST['add_food'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    $image_name = '';
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "food_img/" . $image_name);
    }

    mysqli_query($conn, "INSERT INTO tbl_food 
        (title, description, price, image_name, category_id, featured, active)
        VALUES ('$title','$description','$price','$image_name','$category_id','$featured','$active')");
}

/* ================= DELETE FOOD ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $result = mysqli_query($conn, "SELECT image_name FROM tbl_food WHERE id=$id");
    if ($result && mysqli_num_rows($result) > 0) {
        $img = mysqli_fetch_assoc($result);
        if (!empty($img['image_name']) && file_exists("food_img/" . $img['image_name'])) {
            unlink("food_img/" . $img['image_name']);
        }
    }

    mysqli_query($conn, "DELETE FROM tbl_food WHERE id=$id");

    header("Location: index.php?page=food");
    exit();
}


/* ================= UPDATE FOOD ================= */
if (isset($_POST['update_food'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "food_img/" . $image_name);
        mysqli_query($conn, "UPDATE tbl_food SET image_name='$image_name' WHERE id=$id");
    }

    mysqli_query($conn, "UPDATE tbl_food SET
        title='$title',
        description='$description',
        price='$price',
        category_id='$category_id',
        featured='$featured',
        active='$active'
        WHERE id=$id");
}
?>

<div class="category-container">
    <h2>Manage Food</h2>

    <button class="btn-add" onclick="openAdd()">Add Food</button>

    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
            <th>Category</th>
            <th>Featured</th>
            <th>Active</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "
            SELECT f.*, c.title AS cat_name
            FROM tbl_food f
            LEFT JOIN tbl_category c ON f.category_id = c.id
        ");
        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td>
                <?php if ($row['image_name']) { ?>
                    <img src="food_img/<?= $row['image_name'] ?>" width="60">
                <?php } ?>
            </td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['cat_name'] ?></td>
            <td><?= $row['featured'] ?></td>
            <td><?= $row['active'] ?></td>
            <td>
                <button class="btn-add" onclick='openEdit(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Update</button>
                <a href="index.php?page=food&delete=<?= $row['id'] ?>" onclick="return confirm('Delete this food?')"class="btn-admin" style="background:red;">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- ================= ADD MODAL ================= -->
<div id="addModal" class="modal">
<form method="POST" enctype="multipart/form-data" class="modal-content">
    <h3>Add Food</h3>
    <input name="title" placeholder="Title" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input name="price" type="number" placeholder="Price" required>

    <select name="category_id">
        <?php
        $cats = mysqli_query($conn, "SELECT * FROM tbl_category WHERE active='Yes'");
        while ($c = mysqli_fetch_assoc($cats)) {
            echo "<option value='{$c['id']}'>{$c['title']}</option>";
        }
        ?>
    </select>

    <input type="file" name="image">
    <select name="featured"><option>Yes</option><option>No</option></select>
    <select name="active"><option>Yes</option><option>No</option></select>

    <button class="btn-add" name="add_food">Save</button>
    <button type="button" onclick="closeAdd()">Cancel</button>
</form>
</div>

<!-- ================= EDIT MODAL ================= -->
<div id="editModal" class="modal">
<form method="POST" enctype="multipart/form-data" class="modal-content">
    <input type="hidden" name="id" id="edit_id">
    <input name="title" id="edit_title" required>
    <textarea name="description" id="edit_description"></textarea>
    <input name="price" id="edit_price" type="number">

    <select name="category_id" id="edit_category">
        <?php
        $cats = mysqli_query($conn, "SELECT * FROM tbl_category");
        while ($c = mysqli_fetch_assoc($cats)) {
            echo "<option value='{$c['id']}'>{$c['title']}</option>";
        }
        ?>
    </select>

    <input type="file" name="image">
    <select name="featured" id="edit_featured"><option>Yes</option><option>No</option></select>
    <select name="active" id="edit_active"><option>Yes</option><option>No</option></select>

    <button class="btn-add" name="update_food">Update</button>
    <button type="button" onclick="closeEdit()">Cancel</button>
</form>
</div>

<!-- ================= MODAL SCRIPT ================= -->
<script>
function openAdd(){ document.getElementById('addModal').style.display='block'; }
function closeAdd(){ document.getElementById('addModal').style.display='none'; }

function openEdit(data){
    document.getElementById('editModal').style.display='block';
    edit_id.value = data.id;
    edit_title.value = data.title;
    edit_description.value = data.description;
    edit_price.value = data.price;
    edit_category.value = data.category_id;
    edit_featured.value = data.featured;
    edit_active.value = data.active;
}
function closeEdit(){ document.getElementById('editModal').style.display='none'; }
</script>

<style>
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6)}
.modal-content{background:#fff;padding:20px;width:400px;margin:8% auto}
.modal-content input,textarea,select{width:100%;margin-bottom:10px;padding:8px}
</style>
