<?php include('includes/header.php'); ?>
<?php include('includes/config.php'); ?>

<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    
    // Check if user already exists
    $check_query = "SELECT id FROM users WHERE email='$email' LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $message = "<div class='alert alert-warning text-center'><i class='fas fa-exclamation-circle me-2'></i> This email is already registered.</div>";
    } else {
        // Default role for new signups is 'user'
        $insert_query = "INSERT INTO users (name, email, password, role) 
                         VALUES ('$name', '$email', '$password', 'user')";

        if (mysqli_query($conn, $insert_query)) {
            $message = "<div class='alert alert-success text-center'><i class='fas fa-check-circle me-2'></i> Registration successful! You can now <a href='login.php' class='alert-link'>login</a>.</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'><i class='fas fa-times-circle me-2'></i> Error during registration: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <!-- Using the glass-card class -->
        <div class="col-lg-6 col-md-8 form-box glass-card">
            
            <h3 class="text-center mb-4 text-warning fw-bold">
                <i class="fas fa-user-plus me-2"></i> New User Registration
            </h3>

            <?php echo $message; ?>

            <form method="POST"> 

                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning w-100 mt-2 py-2">
                    <i class="fas fa-user-plus me-2"></i> Register Account
                </button>
                <div class="mt-3 text-center">
                    <a href="login.php" class="text-primary text-decoration-none fw-bold">
                        Already have an account? Login Here
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>