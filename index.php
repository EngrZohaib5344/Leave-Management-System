<?php include('includes/header.php'); ?>

<!-- Hero Section -->
<div class="p-5 text-center bg-light" style="padding-top: 100px !important; background: none;">
    <div class="container glass-card">
        <h1 class="display-4 fw-bold text-primary">
            <i class="fas fa-handshake me-3"></i> Seamless Leave Management
        </h1>
        <p class="lead text-muted mt-4 mb-4">
            Simplify your time off requests, approvals, and tracking in one intuitive, modern system.
        </p>
        <div class="d-grid gap-2 d-md-block">
            <!-- Links use $root_prefix (which is empty string here) -->
            <a href="<?php echo $root_prefix; ?>login.php" class="btn btn-primary btn-lg px-4 me-md-2">
                <i class="fas fa-sign-in-alt me-2"></i> Get Started (Login)
            </a>
            <a href="<?php echo $root_prefix; ?>signup.php" class="btn btn-warning btn-lg px-4">
                <i class="fas fa-user-plus me-2"></i> New User? Register
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container mt-5 mb-5">
    <div class="row text-center">
        
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100">
                <i class="fas fa-clock fa-3x text-success mb-3"></i>
                <h4 class="fw-bold text-success">Real-Time Approvals</h4>
                <p class="text-muted">Admins receive instant notifications and can approve or reject leave requests in a single click.</p>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100">
                <i class="fas fa-chart-bar fa-3x text-primary mb-3"></i>
                <h4 class="fw-bold text-primary">In-Depth Analytics</h4>
                <p class="text-muted">Track usage, trends, and team availability with interactive, role-based dashboard statistics.</p>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100">
                <i class="fas fa-mobile-alt fa-3x text-warning mb-3"></i>
                <h4 class="fw-bold text-warning">Fully Responsive</h4>
                <p class="text-muted">Access the system anytime, anywhere, on any device—from desktop to mobile phone.</p>
            </div>
        </div>
        
    </div>
</div>

<?php include('includes/footer.php'); ?>