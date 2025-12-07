<?php include('includes/header.php'); ?>
<?php include('includes/config.php'); ?>

<?php
// PHP logic remains unchanged
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Note: The original code does not use prepared statements, which is a security risk.
    // For a real project, this MUST be updated to use prepared statements (mysqli or PDO).
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);

        // Start session if not already started (done in header)
        $_SESSION["user_id"] = $data["id"];
        $_SESSION["role"] = $data["role"];
        $_SESSION["name"] = $data["name"];

        if ($data["role"] === "admin") {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <!-- Using the glass-card class -->
        <div class="col-lg-5 col-md-7 form-box glass-card">
            
            <h3 class="text-center mb-4 text-primary fw-bold">
                <i class="fas fa-lock me-2"></i> System Login
            </h3>

            <?php if(isset($error)) { ?>
                <div class="alert alert-danger text-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                </div>
            <?php } ?>

            <!-- Removed onsubmit="return validateLogin()" for cleaner PHP/Server-side flow -->
            <form method="POST"> 

                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2 py-2">
                    <i class="fas fa-sign-in-alt me-2"></i> Secure Login
                </button>
                <div class="mt-3 text-center">
                    <a href="signup.php" class="text-primary text-decoration-none fw-bold">
                        Need an account? Register Here
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>