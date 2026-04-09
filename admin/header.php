<?php
// admin/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="admin-header">
    <div class="brand">
        <h1>Aurora Catering</h1>
        <p>Where Every Bite Feels Like Home.</p>
    </div>

    <div class="admin-user">
        <?php if (isset($_SESSION['admin'])): ?>
            <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong></span>
        <?php endif; ?>
    </div>
</div>
