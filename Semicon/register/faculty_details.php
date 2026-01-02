<?php
session_start();

/* security check */
if (!isset($_SESSION['TEMP_ID']) || $_SESSION['TEMP_ROLE'] !== 'FACULTY') {
    header("Location: registration_status.php?type=error&msg=invalid_access");
    exit;
}
?>
<?php include "../includes/head.php"; ?>
<?php include "../includes/navbar.php"; ?>

<div class="auth-container">
    <div class="auth-card">

        <h2 class="auth-title">Faculty Details</h2>

        <form method="post" action="faculty_submit.php" class="auth-form">

            <label>Faculty Role</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="Director">Director</option>
                <option value="Faculty Advisor">Faculty Advisor</option>
                <option value="Co-Faculty Advisor">Co-Faculty Advisor</option>
            </select>

            <button type="submit" class="auth-btn">Submit Details</button>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>