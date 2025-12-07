<?php 
include('../includes/header.php'); 
include('../includes/config.php');

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// If no ID is passed
if (!isset($_GET['id'])) {
    header("Location: manage_user.php");
    exit();
}

$user_id = $_GET['id'];

// Fetch user data
$query = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Update user on form submit
if (isset($_POST["update"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $update = "UPDATE users SET 
                name = '$name',
                email = '$email',
                password = '$password',
                role = '$role'
               WHERE id = $user_id";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('User updated successfully!'); window.location='manage_user.php';</script>";
    } else {
        echo "<script>alert('Error updating user');</script>";
    }
}

?>

<div class="container mt-4">

    <h3>Edit User</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?php echo $user['name']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo $user['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="text" name="password" class="form-control"
                   value="<?php echo $user['password']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="user" <?php if($user["role"]=="user") echo "selected"; ?>>User</option>
                <option value="admin" <?php if($user["role"]=="admin") echo "selected"; ?>>Admin</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-success">Update User</button>
        <a href="manage_user.php" class="btn btn-secondary">Cancel</a>

    </form>

</div>

<?php include('../includes/footer.php'); ?>
