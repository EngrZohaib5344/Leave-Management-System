<?php 
include('../includes/header.php'); 
include('../includes/config.php');

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

include('../includes/sidebar.php');

// Fetch all users
$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!-- Content Area Start -->
<div class="main-content">
<div class="container-fluid page-container">
    
    <h3 class="mb-4 text-primary fw-bold">
        <i class="fas fa-users-cog me-2"></i> Manage System Users
    </h3>

    <div class="d-flex justify-content-end mb-3">
        <a href="add_user.php" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i> Add New User
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><i class="fas fa-user me-1 text-success"></i> <?php echo $row["name"]; ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td>
                            <?php 
                                $role_badge = ($row["role"] == "admin") ? 'bg-danger' : 'bg-secondary';
                                echo "<span class='badge $role_badge p-2'>". ucfirst($row["role"]) ."</span>"; 
                            ?>
                        </td>

                        <td class="d-flex gap-2">
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <button type="button" class="btn btn-sm btn-danger" 
                                onclick="if(confirm('Are you sure you want to delete this user? This cannot be undone.')) { window.location='delete_user.php?id=<?php echo $row['id']; ?>' }"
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