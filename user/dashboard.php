<?php 
include('../includes/header.php'); 
include('../includes/config.php');

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}

include('../includes/sidebar.php'); // Include the sidebar

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["name"];

// --- Analytics Queries ---
$q_pending = "SELECT COUNT(id) AS pending FROM leaves WHERE user_id=$user_id AND status='Pending'";
$q_approved = "SELECT COUNT(id) AS approved FROM leaves WHERE user_id=$user_id AND status='Approved'";
$q_rejected = "SELECT COUNT(id) AS rejected FROM leaves WHERE user_id=$user_id AND status='Rejected'";

$pending = mysqli_fetch_assoc(mysqli_query($conn, $q_pending))['pending'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, $q_approved))['approved'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, $q_rejected))['rejected'];

// --- Leave History Query ---
$history_query = "SELECT * FROM leaves WHERE user_id=$user_id ORDER BY id DESC LIMIT 5";
$history_result = mysqli_query($conn, $history_query);
?>

<!-- Content Area Start -->
<div class="main-content">
<div class="container-fluid page-container">
    
    <h3 class="mb-4 text-primary fw-bold">
        <i class="fas fa-tachometer-alt me-2"></i> Welcome Back, <?php echo $user_name; ?>
    </h3>

    <!-- ROW FOR STATS CARDS (Analytics) -->
    <div class="row mb-5">
        
        <!-- Card 1: Pending Leaves -->
        <div class="col-md-4 mb-3">
            <div class="card stat-card bg-warning text-dark">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">Pending Requests</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $pending; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-clock card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Approved Leaves -->
        <div class="col-md-4 mb-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">Approved Leaves</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $approved; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-check-circle card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Rejected Leaves -->
        <div class="col-md-4 mb-3">
            <div class="card stat-card bg-danger text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="card-title text-uppercase mb-2">Rejected Leaves</h6>
                            <h1 class="display-4 fw-bold mb-0"><?php echo $rejected; ?></h1>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-times-circle card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END ROW FOR STATS CARDS -->
    
    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
        <h4><i class="fas fa-history me-2"></i> Recent Leave History</h4>
        <a href="apply_leave.php" class="btn btn-primary">
            <i class="fas fa-paper-plane me-1"></i> Apply for Leave
        </a>
    </div>

    <!-- LEAVE HISTORY TABLE -->
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($history_result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($history_result)) { ?>
                        <tr>
                            <td><?php echo $row['leave_type']; ?></td>
                            <td><?php echo $row['start_date']; ?></td>
                            <td><?php echo $row['end_date']; ?></td>
                            <td><?php echo substr($row['reason'], 0, 50) . (strlen($row['reason']) > 50 ? '...' : ''); ?></td>
                            <td>
                                <?php 
                                    $badge_class = '';
                                    if ($row["status"] == "Pending") $badge_class = 'bg-warning text-dark';
                                    else if ($row["status"] == "Approved") $badge_class = 'bg-success';
                                    else $badge_class = 'bg-danger';
                                    echo "<span class='badge $badge_class'>{$row['status']}</span>";
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No recent leave requests found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</div> <!-- Content Area End -->

<?php include('../includes/footer.php'); ?>