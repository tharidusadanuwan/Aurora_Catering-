<?php
include '../dbconnect.php';


/* DELETE ORDER */
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM tbl_order WHERE id='$delete_id'");
    header("Location: order.php");
    exit;
}

/* UPDATE ORDER */
if (isset($_POST['update_order'])) {
    $id      = $_POST['id'];
    $qty     = $_POST['qty'];
    $price   = $_POST['price'];
    $status  = $_POST['status'];
    $total   = $qty * $price;

    $sql = "UPDATE tbl_order SET 
                qty='$qty',
                price='$price',
                total='$total',
                status='$status'
            WHERE id='$id'";
    mysqli_query($conn, $sql);

    header("Location: order.php");
    exit;
}

/* FETCH ORDERS */
$orders = mysqli_query($conn, "SELECT * FROM tbl_order ORDER BY order_data DESC");
?>

<div class="category-container">
    <h2>Manage Orders</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Food</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status</th>
            <th>Customer</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($orders)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['food']); ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['qty']; ?></td>
            <td><?php echo $row['total']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['customer_contact']; ?></td>
            <td>
                <button class="btn-add" onclick="openModal(
                    '<?php echo $row['id']; ?>',
                    '<?php echo $row['price']; ?>',
                    '<?php echo $row['qty']; ?>',
                    '<?php echo $row['status']; ?>'
                )">Update</button>

                <a href="order.php?delete_id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Delete this order?')"
                   class="btn-add"
                   style="background:#c0392b;">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- UPDATE MODAL -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Update Order</h3>

        <form method="POST">
            <input type="hidden" name="id" id="order_id">

            <label>Price</label>
            <input type="number" name="price" id="price" required>

            <label>Quantity</label>
            <input type="number" name="qty" id="qty" required>

            <label>Status</label>
            <select name="status" id="status" required>
                <option>Ordered</option>
                <option>Accepted</option>
                <option>Ready</option>
                <option>Deliver</option>
                <option>Delivered</option>
            </select>

            <input type="submit" name="update_order" value="Update Order" class="btn-add">
        </form>
    </div>
</div>

<script>
function openModal(id, price, qty, status) {
    document.getElementById('order_id').value = id;
    document.getElementById('price').value = price;
    document.getElementById('qty').value = qty;
    document.getElementById('status').value = status;
    document.getElementById('orderModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('orderModal').style.display = 'none';
}
</script>




