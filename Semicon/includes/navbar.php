<?php
include 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* detect current page */
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoginPage = ($currentPage === 'login.php');
$isRegisterPage = ($currentPage === 'register.php');
?>
<nav class="navbar">

    <a href="/Semicon/index.php" class="brand-logo">
        <img src="/Semicon/assets/images/logo.png" alt="Semicon Logo">
        <span class="brand-text">SEMICON SOCIETY</span>
    </a>

    <ul class="nav-links">

        <?php if (isset($_SESSION['User_ID'])): ?>
            <?php $rights = $_SESSION['Rights']; ?>

            <li>
                <a href="/Semicon/Login/dashboard/<?php echo strtolower($rights); ?>.php">
                    Dashboard
                </a>
            </li>

            <?php if (in_array($rights, ['ADMIN','FACULTY'])): ?>
                <li><a href="/Semicon/admin/approvals.php">Approvals</a></li>
            <?php endif; ?>

            <?php if (in_array($rights, ['ADMIN','CORE','FACULTY'])): ?>
                <li><a href="/Semicon/management/members.php">Manage Members</a></li>
            <?php endif; ?>
        <?php endif; ?>

        <li><a href="/Semicon/about.php">About</a></li>
        <li><a href="/Semicon/team.php">Team</a></li>
        <li><a href="/Semicon/events/events.php">Events</a></li>
        <li><a href="/Semicon/contact.php">Contact</a></li>

        <?php if (isset($_SESSION['User_ID'])): ?>

            <li><a href="/Semicon/Login/logout.php">Logout</a></li>

            <?php
            // Fetch Profile Image Logic (Kept same as before)
            $uid = $_SESSION['User_ID'];
            // Assuming $conn is available from include 'db.php'
            $stmt = mysqli_prepare($conn, "SELECT profile_img FROM users WHERE User_ID = ?");
            mysqli_stmt_bind_param($stmt, "s", $uid);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);

            $img = 'team-placeholder.png';
            if (!empty($user['profile_img'])) {
                $path = $_SERVER['DOCUMENT_ROOT']."/Semicon/assets/images/".$user['profile_img'];
                if (file_exists($path)) {
                    $img = $user['profile_img'];
                }
            }
            ?>

            <li>
                <a href="/Semicon/profile/profile.php" class="profile-link">
                    <img 
                        src="/Semicon/assets/images/<?php echo htmlspecialchars($img); ?>" 
                        alt="Profile" 
                        class="profile-img"
                    >
                </a>
            </li>

        <?php else: ?>

            <?php if ($isLoginPage): ?>
                <li><a href="/Semicon/register/register.php">Register</a></li>
            <?php elseif ($isRegisterPage): ?>
                <li><a href="/Semicon/Login/login.php">Login</a></li>
            <?php else: ?>
                <li><a href="/Semicon/Login/login.php">Login</a></li>
            <?php endif; ?>

        <?php endif; ?>
    </ul>

    <div class="menu-toggle">☰</div>
</nav>