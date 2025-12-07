<!-- Close content area and main content wrapper -->
<?php if (isset($_SESSION["role"])): ?>
    </div><!-- Close main-content -->
<?php endif; ?>
</div><!-- Close main-content-wrapper -->

<!-- Footer Section -->
<footer>
    <div class="container-fluid">
        &copy; <?php echo date("Y"); ?> Leave Management System | Developed by Zohaib Khan
    </div>
</footer>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Existing project JS (now contains sidebar toggle) -->
<script src="<?php echo $root_prefix ?? ''; ?>assets/script.js"></script>

</body>
</html>