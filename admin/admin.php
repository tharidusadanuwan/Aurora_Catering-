<?php
include 'dbconnect.php';

/* ================= DELETE ADMIN ================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tbl_admin WHERE id=$id");
}

/* ================= UPDATE ADMIN ================= */
if (isset($_POST['update_admin'])) {
    $id = $_POST['id'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $password  = $_POST['password'];

    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE tbl_admin SET full_name='$full_name', username='$username', password='$password' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE tbl_admin SET full_name='$full_name', username='$username' WHERE id=$id");
    }
}
?>

<div class="category-container">
    <h2>Manage Admins</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Password</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM tbl_admin");
        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['full_name'] ?></td>
            <td><?= $row['username'] ?></td>
            <td>********</td>
            <td>
                <button class="btn-add" onclick='openEdit(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Update</button>
                <a href="index.php?page=admin&delete=<?= $row['id'] ?>" onclick="return confirm('Delete this admin?')" class="btn-admin" style="background:red;">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- ================= EDIT MODAL ================= -->
<div id="editModal" class="modal">
<form method="POST" class="modal-content">
    <input type="hidden" name="id" id="edit_id">
    <input name="full_name" id="edit_full_name" placeholder="Full Name" required>
    <input name="username" id="edit_username" placeholder="Username" required>
    <input name="password" id="edit_password" placeholder="New Password (leave blank to keep current)">
    
    <button class="btn-add" name="update_admin">Update</button>
    <button type="button" onclick="closeEdit()">Cancel</button>
</form>
</div>

<!-- ================= MODAL SCRIPT ================= -->
<script>
function openEdit(data){
    document.getElementById('editModal').style.display='block';
    edit_id.value = data.id;
    edit_full_name.value = data.full_name;
    edit_username.value = data.username;
    edit_password.value = '';
}
function closeEdit(){ document.getElementById('editModal').style.display='none'; }
</script>

<style>
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);}
.modal-content{background:#fff;padding:20px;width:400px;margin:8% auto;}
.modal-content input{width:100%;margin-bottom:10px;padding:8px;}
</style>
