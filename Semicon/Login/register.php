<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="auth-container">
    <div class="auth-card">

        <h1 class="auth-title">New Member Registration</h1>
        <p class="auth-subtitle">Submit details for admin approval</p>

        <!-- FORM START -->
        <form 
            method="post"
            action="register_submit.php"
            enctype="multipart/form-data"
            class="auth-form"
        >
            <div class="form-group">
                <label>User ID</label>
                <input type="text" name="User_ID" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="Username" required>
            </div>

            <div class="form-group">
                <label>Roll Number</label>
                <input type="text" name="Roll_No" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="Email_ID" required>
            </div>

            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="Contact_No" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="Pass" required>
            </div>

            <div class="form-group">
                <label>Role / Rights</label>
                <select name="Rights" required>
                    <option value="">Select Role</option>
                    <option value="MEMBER">Member</option>
                    <option value="JUNIOR">Junior Council</option>
                    <option value="SENIOR">Senior Council</option>
                    <option value="CORE">Core Council</option>
                    <option value="FACULTY">Faculty</option>
                </select>
            </div>

            <div class="form-group">
                <label>Profile Picture (optional)</label>
                <input type="file" name="profile_img" accept="image/*">
            </div>

            <button type="submit" class="auth-btn">
                Submit for Approval
            </button>

        </form>
        <!-- FORM END -->

        <p class="auth-note">
            Registration requires admin approval before login.
        </p>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
