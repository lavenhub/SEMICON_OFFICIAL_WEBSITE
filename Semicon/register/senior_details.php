<?php
session_start();

/* security check */
if (!isset($_SESSION['TEMP_ID']) || $_SESSION['TEMP_ROLE'] !== 'SENIOR') {
    header("Location: registration_status.php?type=error&msg=invalid_access");
    exit;
}
?>

<?php include "../includes/head.php"; ?>
<?php include "../includes/navbar.php"; ?>

<div class="auth-container">
    <div class="auth-card">

        <h2 class="auth-title">Senior Council Details</h2>

        <form method="post" action="senior_submit.php" class="auth-form">

            <label>Year of Study</label>
            <select name="Year_of_Study" required>
                <option value="">Select Role</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>

            <label>Branch</label>
            <select name="Branch" required>
                <option value="">Select Role</option>
                <option value="Electrical Engineering">Electrical Engineering</option>
                <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                <option value="Engineering Physics">Engineering Physics</option>
            </select>

            <label>Senior Role</label>
            <select name="Role" required>
                <option value="">Select Role</option>
                <option value="Electronics Director">Electronics Director</option>
                <option value="AI/ML Director">AI/ML Director</option>
                <option value="Quantum Director">Quantum Director</option>
                <option value="Events Director">Events Director</option>
                <option value="Design Director">Design Director</option>
                <option value="Corporate Director">Corporate Director</option>
                <option value="Project Director">Project Director</option>
                <option value="PR Director">PR Director</option>
                <option value="Logistics Director">Logistics Director</option>
                <!-- add more if needed -->
            </select>

            <button type="submit" class="auth-btn">Submit Details</button>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>