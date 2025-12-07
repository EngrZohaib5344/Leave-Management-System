<?php
include('../includes/header.php');
include('../includes/config.php');

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/sidebar.php');

// Fetch leave types
$types = mysqli_query($conn, "SELECT * FROM leave_types");
$message = "";

// When form is submitted
if (isset($_POST["submit"])) {
    $user_id = $_SESSION["user_id"];
    $leave_type = $_POST["leave_type"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $reason = $_POST["reason"];

    // Basic server-side date validation
    if ($start_date > $end_date) {
        $message = "<div class='alert alert-danger'>Start date cannot be after the end date.</div>";
    } else {
        // Insert into DB (Note: SQL Injection Risk, update with prepared statements)
        $query = "INSERT INTO leaves (user_id, leave_type, start_date, end_date, reason, status)
                    VALUES ('$user_id', '$leave_type', '$start_date', '$end_date', '$reason', 'Pending')";

        if (mysqli_query($conn, $query)) {
            // Redirect instead of using alert()
            header("Location: dashboard.php?msg=applied");
            exit();
        } else {
            $message = "<div class='alert alert-danger'>Error submitting leave: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!-- Content Area Start -->
<div class="main-content">
<div class="container-fluid page-container">

    <h3 class="mb-4 text-primary fw-bold">
        <i class="fas fa-paper-plane me-2"></i> Submit New Leave Request
    </h3>

    <?php echo $message; ?>

    <form method="POST" class="glass-card">

        <div class="mb-3">
            <label class="form-label fw-bold">Leave Type <span class="text-danger">*</span></label>
            <select name="leave_type" class="form-control" required>
                <option value="">-- Select Type --</option>
                <?php while($row = mysqli_fetch_assoc($types)) { ?>
                    <option value="<?php echo $row['type_name']; ?>">
                        <?php echo $row['type_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                <input type="date" name="start_date" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">End Date <span class="text-danger">*</span></label>
                <input type="date" name="end_date" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Reason <span class="text-danger">*</span></label>
            <textarea name="reason" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100 py-2">
            <i class="fas fa-check-circle me-2"></i> Submit Leave Request
        </button>

    </form>

</div>
</div> <!-- Content Area End -->

<?php include('../includes/footer.php'); ?>