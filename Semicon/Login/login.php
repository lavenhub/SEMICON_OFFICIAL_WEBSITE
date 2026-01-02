<?php include '../includes/head.php'; ?>
<?php include "../includes/navbar.php"; ?>

<div class="auth-container">
    <div class="auth-card">

        <h2 class="auth-title">Member Login</h2>

        <form method="post" action="authenticate.php" class="auth-form">

            <label>User ID</label>
            <input type="text" name="User_ID" required>

            <label>Password</label>
            <input type="password" name="Pass" required>

            <button type="submit" class="auth-btn">Login</button>
        </form>

        <p class="auth-link">
            New here? <a href="../register/register.php">Create an account</a>
        </p>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
