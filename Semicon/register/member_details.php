<?php
session_start();

// security check
if (!isset($_SESSION['TEMP_ID']) || $_SESSION['TEMP_ROLE'] !== 'MEMBER') {
    header("Location: registration_status.php?type=error&msg=invalid_access");
    exit;
}
?>

<?php include "../includes/head.php"; ?>
<?php include "../includes/navbar.php"; ?>

<div class="auth-container">
    <div class="auth-card">

        <h2 class="auth-title">Member Details</h2>

        <form method="post" action="member_submit.php" class="auth-form">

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

            <label>Technical Department</label>
            <select name="Technical_Department" required>
                <option value="Electronics">Electronics</option>
                <option value="AI/ML">AI/ML</option>
                <option value="Quantum">Quantum</option>
            </select>

            <label>Non‑Technical Department</label>
            <select name="Non_Technical_Department" required>
                <option value="Project">Project</option>
                <option value="Events">Events</option>
                <option value="Corporate">Corporate</option>
                <option value="Design">Design</option>
                <option value="PR">PR</option>
                <option value="Logistics">Logistics</option>
            </select>

            <button type="submit" class="auth-btn">Submit Details</button>

        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>