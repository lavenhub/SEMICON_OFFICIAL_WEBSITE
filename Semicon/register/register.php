<?php
session_start();

if (isset($_SESSION['User_ID'])) {
    header("Location: /Semicon/index.php");
    exit;
}
?>

<?php include '../includes/head.php'; ?>
<?php include "../includes/navbar.php"; ?>

<div class="auth-container">
    <div class="auth-card">

        <h2 class="auth-title">Register New Member</h2>

        <form method="post" action="register_submit.php" enctype="multipart/form-data" class="auth-form">

            <label>Name</label>
            <input type="text" name="Username" required>

            <label>Roll No</label>
            <input type="text" name="Roll_No" required>

            <label>Email</label>
            <input type="email" name="Email_ID" required>

            <label>Contact No</label>
            <input type="text" name="Contact_No" required>

            <label>Create Password</label>
            <input type="password" name="Pass" required>

            <label>Rights</label>
            <select name="Rights" required>
                <option value="MEMBER">Member</option>
                <option value="JUNIOR">Junior Council</option>
                <option value="SENIOR">Senior Council</option>
                <option value="CORE">Core Council</option>
                <option value="FACULTY">Faculty</option>
            </select>

            <label>Upload profile picture (optional)</label>
            <label for="profile_img" class="input-file-label-register">
                Choose file (.jpg or .png or .jpeg)
            </label>
            <input
            type="file"
            id="profile_img"
            name="profile_img"
            accept="image/*"
            hidden
            >
            <button type="submit" class="auth-btn">Register</button>
        </form>
        <p class="auth-link">
            Already have an account? <a href="../Login/login.php">Login here</a>
        </p>
    </div>
</div>

<?php include "../includes/footer.php"; ?>