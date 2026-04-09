<?php
include 'dbconnect.php';

/* ================= DELETE USER ================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tbl_user WHERE user_id=$id");
}

/* ================= UPDATE USER ================= */
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE tbl_user SET username='$username', Email='$email', password='$password' WHERE user_id=$id");
    } else {
        mysqli_query($conn, "UPDATE tbl_user SET username='$username', Email='$email' WHERE user_id=$id");
    }
}
?>

<div class="category-container">
    <h2>Manage Users</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM tbl_user");
        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['user_id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['Email'] ?></td>
            <td>********</td>
            <td>
                <button class="btn-add" onclick='openEdit(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Update</button>
                <a href="index.php?page=user&delete=<?= $row['user_id'] ?>" onclick="return confirm('Delete this user?')" class="btn-admin" style="background:red;">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- ================= EDIT MODAL ================= -->
<div id="editModal" class="modal">
<form method="POST" class="modal-content">
    <input type="hidden" name="id" id="edit_id">
    <input name="username" id="edit_username" placeholder="Username" required>
    <input name="email" id="edit_email" placeholder="Email" type="email" required>
    <input name="password" id="edit_password" placeholder="New Password (leave blank to keep current)">
    
    <button class="btn-add" name="update_user">Update</button>
    <button type="button" onclick="closeEdit()">Cancel</button>
</form>
</div>

<!-- ================= MODAL SCRIPT ================= -->
<script>
function openEdit(data){
    document.getElementById('editModal').style.display='block';
    edit_id.value = data.user_id;
    edit_username.value = data.username;
    edit_email.value = data.Email;
    edit_password.value = '';
}
function closeEdit(){ document.getElementById('editModal').style.display='none'; }
</script>

<style>
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);}
.modal-content{background:#fff;padding:20px;width:400px;margin:8% auto;}
.modal-content input{width:100%;margin-bottom:10px;padding:8px;}
</style>
