<?php 
include('../includes/header.php'); 
include('../includes/config.php');

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

include('../includes/sidebar.php'); // Include the sidebar

// --- Analytics Queries ---
// 1. Total Users
$q1 = "SELECT COUNT(id) AS total_users FROM users WHERE role='user'";
$q2 = "SELECT COUNT(id) AS total_admins FROM users WHERE role='admin'";
$q3 = "SELECT COUNT(id) AS pending FROM leaves WHERE status='Pending'";
$q4 = "SELECT COUNT(id) AS total_leaves FROM leaves";

$res1 = mysqli_fetch_assoc(mysqli_query($conn, $q1));
$res2 = mysqli_fetch_assoc(mysqli_query($conn, $q2));
$res3 = mysqli_fetch_assoc(mysqli_query($conn, $q3));
$res4 = mysqli_fetch_assoc(mysqli_query($conn, $q4));

$total_employees = $res1['total_users'];
$total_admins = $res2['total_admins'];
$pending_requests = $res3['pending'];
$total_requests = $res4['total_leaves'];
// --- END Analytics Queries ---
?>

<!-- Content Area Start -->
<div class="main-content">
<div class="container-fluid page-container">
    
    <h3 class="mb-4 text-primary fw-bold">
        <i class="fas fa-chart-line me-2"></i> System Analytics Dashboard
    </h3>

    <!-- Status Message Display -->
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'status_updated'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> Leave status updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- ROW FOR STATS CARDS -->
    <div class="row mb-5">
        
        <!-- Card 1: Total Employees (Users) -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">Total Employees</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $total_employees; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-users fa-3x card-icon text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <a href="manage_user.php" class="text-primary text-decoration-none fw-bold">
                        Manage Users <i class="fas fa-arrow-circle-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card 2: Pending Requests -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-warning text-dark">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">Pending Requests</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $pending_requests; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-clock fa-3x card-icon text-dark"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <a href="manage_leaves.php" class="text-warning text-decoration-none fw-bold">
                        Review Leaves <i class="fas fa-arrow-circle-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Leave Requests -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">Total Requests</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $total_requests; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-list-ul fa-3x card-icon text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <a href="manage_leaves.php" class="text-info text-decoration-none fw-bold">
                        View History <i class="fas fa-arrow-circle-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Card 4: Total Admins -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-secondary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">System Admins</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $total_admins; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-user-shield fa-3x card-icon text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <span class="text-secondary fw-bold">System Role</span>
                </div>
            </div>
        </div>

    </div>
    <!-- END ROW FOR STATS CARDS -->
    
    <div class="row">
        <div class="col-12">
            <!-- Placeholder for chart/graph integration if needed -->
            <div class="glass-card text-center py-5 my-4">
                <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Advanced Reporting & Charts Placeholder</h4>
                <p>This area can be used for detailed leave type distribution charts.</p>
            </div>
        </div>
    </div>


</div>
</div> <!-- Content Area End -->

<?php include('../includes/footer.php'); ?>