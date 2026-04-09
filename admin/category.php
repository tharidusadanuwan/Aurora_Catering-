<?php
include 'dbconnect.php'; // already included in index.php


// Handle Add Category
if (isset($_POST['add_category'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    // Handle image upload
    $image_name = '';
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $target = 'category_img/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "INSERT INTO tbl_category (title, image_name, featured, active) 
            VALUES ('$title', '$image_name', '$featured', '$active')";
    mysqli_query($conn, $sql);
    header("Location: index.php?page=category");
    exit();
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get image name first to delete
    $res = mysqli_query($conn, "SELECT image_name FROM tbl_category WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if ($row['image_name'] != '' && file_exists('category_img/' . $row['image_name'])) {
        unlink('category_img/' . $row['image_name']);
    }

    mysqli_query($conn, "DELETE FROM tbl_category WHERE id=$id");
    header("Location: index.php?page=category");
    exit();
}

// Handle Update Category
if (isset($_POST['update_category'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    $sql = "SELECT image_name FROM tbl_category WHERE id=$id";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    $image_name = $row['image_name'];

    // Upload new image if exists
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != '') {
        if ($image_name != '' && file_exists('category_img/' . $image_name)) {
            unlink('category_img/' . $image_name); // remove old image
        }
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'category_img/' . $image_name);
    }

    $sql = "UPDATE tbl_category SET title='$title', image_name='$image_name', featured='$featured', active='$active' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: index.php?page=category");
    exit();
}

// Fetch all categories
$categories = mysqli_query($conn, "SELECT * FROM tbl_category ORDER BY id DESC");
?>

<div class="category-container">
    <h2>Manage Categories</h2>

    <button class="btn-add" onclick="openAddModal()">Add Category</button>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Image</th>
                <th>Featured</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($categories)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['title']; ?></td>
                    <td>
                        <?php if($row['image_name'] != ''): ?>
                            <img src="category_img/<?= $row['image_name']; ?>" width="80">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?= $row['featured']; ?></td>
                    <td><?= $row['active']; ?></td>
                    <td>
                        <button class="btn-add" onclick="openUpdateModal(<?= $row['id']; ?>, '<?= $row['title']; ?>', '<?= $row['featured']; ?>', '<?= $row['active']; ?>')">Update</button>
                        <a href="index.php?page=category&delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn-admin" style="background:red;">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Add Category Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAddModal()">&times;</span>
        <h2>Add Category</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Category Title" required>
            <input type="file" name="image">
            <select name="featured" required>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
            <select name="active" required>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
            <input type="submit" name="add_category" value="Add Category" class="btn-admin">
        </form>
    </div>
</div>

<!-- Update Category Modal -->
<div id="updateModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeUpdateModal()">&times;</span>
        <h2>Update Category</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="update_id">
            <input type="text" name="title" id="update_title" placeholder="Category Title" required>
            <input type="file" name="image">
            <select name="featured" id="update_featured" required>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
            <select name="active" id="update_active" required>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
            <input type="submit" name="update_category" value="Update Category" class="btn-admin">
        </form>
    </div>
</div>

<script>
// Add Modal
function openAddModal() {
    document.getElementById('addModal').style.display = 'block';
}
function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

// Update Modal
function openUpdateModal(id, title, featured, active) {
    document.getElementById('update_id').value = id;
    document.getElementById('update_title').value = title;
    document.getElementById('update_featured').value = featured;
    document.getElementById('update_active').value = active;
    document.getElementById('updateModal').style.display = 'block';
}
function closeUpdateModal() {
    document.getElementById('updateModal').style.display = 'none';
}

// Close modals if clicked outside
window.onclick = function(event) {
    if (event.target == document.getElementById('addModal')) {
        closeAddModal();
    }
    if (event.target == document.getElementById('updateModal')) {
        closeUpdateModal();
    }
}
</script>
