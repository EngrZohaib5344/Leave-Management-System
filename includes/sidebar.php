<?php 
// This file assumes session_start() has been called in header.php
$root_prefix = '../'; // Default for admin/user folder
$role = $_SESSION["role"] ?? null;
?>

<?php if ($role): ?>
<!-- Sidebar element -->
<div class="sidebar">
    <div class="d-flex flex-column p-3">
        
        <p class="text-white-50 fw-bold border-bottom pb-2 mb-3">
            <i class="fas fa-cogs me-2"></i> NAVIGATION
        </p>

        <?php if ($role === "admin"): ?>
            <a href="<?php echo $root_prefix; ?>admin/dashboard.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="<?php echo $root_prefix; ?>admin/manage_user.php" class="nav-link">
                <i class="fas fa-users-cog"></i> Manage Users
            </a>
            <a href="<?php echo $root_prefix; ?>admin/manage_leaves.php" class="nav-link">
                <i class="fas fa-clipboard-list"></i> Manage Leaves
            </a>
            
        <?php elseif ($role === "user"): ?>
            <a href="<?php echo $root_prefix; ?>user/dashboard.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="<?php echo $root_prefix; ?>user/apply_leave.php" class="nav-link">
                <i class="fas fa-paper-plane"></i> Apply for Leave
            </a>
            <!-- Could add 'view_history.php' here later -->
        <?php endif; ?>
        
        <p class="text-white-50 fw-bold border-bottom pt-4 pb-2 mb-3 mt-auto">
            <i class="fas fa-sign-out-alt me-2"></i> SYSTEM
        </p>
        <a href="<?php echo $root_prefix; ?>logout.php" class="nav-link text-danger">
            <i class="fas fa-power-off"></i> Logout
        </a>

    </div>
</div>
<?php endif; ?>
<!-- Closing the layout wrapper and content area is done in footer.php -->