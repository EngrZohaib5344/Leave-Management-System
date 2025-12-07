<?php 
include('../includes/header.php'); 
include('../includes/config.php');

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

include('../includes/sidebar.php');

// Fetch all leave requests
$query = "SELECT leaves.*, users.name 
          FROM leaves 
          JOIN users ON leaves.user_id = users.id
          ORDER BY leaves.id DESC";

$result = mysqli_query($conn, $query);
?>

<!-- Content Area Start -->
<div class="main-content">
<div class="container-fluid page-container">
    
    <h3 class="mb-4 text-primary fw-bold">
        <i class="fas fa-clipboard-list me-2"></i> Manage Leave Requests
    </h3>

    <!-- Status Message Display (for delete/update operations) -->
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-trash-alt me-2"></i> Leave request deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><i class="fas fa-user-tag me-1 text-primary"></i> <?php echo $row['name']; ?></td>
                        <td><?php echo $row['leave_type']; ?></td>
                        <td><?php echo date("M d, Y", strtotime($row['start_date'])); ?></td>
                        <td><?php echo date("M d, Y", strtotime($row['end_date'])); ?></td>
                        <td><?php echo substr($row['reason'], 0, 40) . (strlen($row['reason']) > 40 ? '...' : ''); ?></td>

                        <td>
                            <?php 
                                $badge_class = '';
                                if ($row["status"] == "Pending") $badge_class = 'bg-warning text-dark';
                                else if ($row["status"] == "Approved") $badge_class = 'bg-success';
                                else $badge_class = 'bg-danger';
                                echo "<span class='badge $badge_class p-2'>{$row['status']}</span>";
                            ?>
                        </td>

                        <td class="d-flex gap-2">
                            <a href="update_leave.php?id=<?php echo $row['id']; ?>&status=Approved" 
                               class="btn btn-sm btn-success" title="Approve">
                                <i class="fas fa-check"></i>
                            </a>

                            <a href="update_leave.php?id=<?php echo $row['id']; ?>&status=Rejected" 
                               class="btn btn-sm btn-danger" title="Reject">
                                <i class="fas fa-times"></i>
                            </a>

                            <button type="button" class="btn btn-sm btn-dark" 
                                onclick="if(confirm('Are you sure you want to delete this leave request?')) { window.location='delete_leave.php?id=<?php echo $row['id']; ?>' }"
                                title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>
</div> <!-- Content Area End -->

<?php include('../includes/footer.php'); ?>