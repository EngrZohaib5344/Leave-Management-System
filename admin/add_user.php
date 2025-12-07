<?php 
include('../includes/header.php'); 
include('../includes/config.php');

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

include('../includes/sidebar.php');

// Initialize message variable
$message = "";

// Insert user if form submitted
if (isset($_POST["submit"])) {

    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $role = mysqli_real_escape_string($conn, $_POST["role"]);

    // PREPARED STATEMENT (SAFE)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        header("Location: manage_user.php?msg=added");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Error adding user: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>

<!-- Content Area Start -->
<div class="main-content">
<div class="container-fluid page-container">
    
    <h3 class="mb-4 text-primary fw-bold">
        <i class="fas fa-user-plus me-2"></i> Add New System User
    </h3>

    <!-- Display Message -->
    <?php echo $message; ?>

    <form method="POST" class="glass-card">

        <div class="mb-3">
            <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Temporary Password <span class="text-danger">*</span></label>
            <input type="text" name="password" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Role <span class="text-danger">*</span></label>
            <select name="role" class="form-control" required>
                <option value="user">User (Employee)</option>
                <option value="admin">Admin (Manager)</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn btn-success me-2">
            <i class="fas fa-plus-circle me-1"></i> Add User
        </button>
        <a href="manage_user.php" class="btn btn-secondary">
            <i class="fas fa-times-circle me-1"></i> Cancel
        </a>

    </form>
</div>
</div> <!-- Content Area End -->

<?php include('../includes/footer.php'); ?>
