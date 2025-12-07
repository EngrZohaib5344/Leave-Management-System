<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Define the root prefix based on the current script location to ensure correct includes
$current_path = $_SERVER['PHP_SELF'];

// Determine the depth of the current script path relative to the root directory.
// This FIXES the "Not Found" issue by using relative paths.
$root_prefix = ''; // Default: root directory (e.g., index.php, login.php)

// If the path contains /admin/ or /user/, we are in a subdirectory and need to go up one level.
if (strpos($current_path, '/admin/') !== false || strpos($current_path, '/user/') !== false) {
    $root_prefix = '../';
}

// NOTE: All internal links must now use $root_prefix (e.g., $root_prefix . 'login.php')
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management System - <?php echo isset($_SESSION["role"]) ? ucfirst($_SESSION["role"]) : 'Home'; ?></title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
             href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" 
             href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Glassmorphism Styles (uses $root_prefix) -->
    <link rel="stylesheet" href="<?php echo $root_prefix; ?>assets/webStyle.css">
</head>
<body>

<!-- Fixed Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary"> 
    <div class="container-fluid">
        
        <?php if (isset($_SESSION["role"])): ?>
            <!-- Sidebar Toggle Button (Visible on small screens) -->
            <button class="btn btn-sm btn-light d-lg-none me-2" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        <?php endif; ?>

        <a class="navbar-brand fw-bold" href="<?php echo $root_prefix; ?>index.php">
            <i class="fas fa-calendar-alt me-2"></i> LEAVE MANAGEMENT
        </a>
        
        <div class="ms-auto">
            <ul class="navbar-nav">
                <?php if (isset($_SESSION["name"])): ?>
                    <!-- Logged-in User Info -->
                    <li class="nav-item d-flex align-items-center me-3">
                        <span class="nav-link text-warning fw-bold">
                           <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION["name"]; ?> (<?php echo ucfirst($_SESSION["role"]); ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-danger" href="<?php echo $root_prefix; ?>logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Public Links -->
                    <li class="nav-item me-2">
                        <a class="btn btn-sm btn-light text-primary" href="<?php echo $root_prefix; ?>login.php">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-warning" href="<?php echo $root_prefix; ?>signup.php">
                            <i class="fas fa-user-plus me-1"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Main content wrapper starts here -->
<div class="main-content-wrapper">
    <!-- The sidebar.php will be included here if the user is logged in -->