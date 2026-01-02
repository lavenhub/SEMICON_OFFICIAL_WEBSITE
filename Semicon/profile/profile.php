<?php
include '../includes/auth_check.php';
include '../includes/db.php';
include '../includes/head.php';
include '../includes/navbar.php';

$uid = $_SESSION['User_ID'];

$stmt = mysqli_prepare($conn, 
"
    SELECT User_ID, Username, Roll_No, Email_ID, Contact_No, Rights, profile_img
    FROM users
    WHERE User_ID = ?
");

mysqli_stmt_bind_param($stmt, "s", $uid);
mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<section class="profile-section">

    <h1 class="auth-title">My Profile</h1>

    <?php
    $img = (
        !empty($user['profile_img']) &&
        file_exists("../assets/images/" . $user['profile_img'])
    )
        ? $user['profile_img']
        : 'team-placeholder.png';
    ?>

    <div class="profile-card">
        <img src="../assets/images/<?php echo htmlspecialchars($img); ?>" class="profile-img">
        
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['Username']); ?></p>
        <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['User_ID']); ?></p>
        <p><strong>Roll No:</strong> <?php echo htmlspecialchars($user['Roll_No']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email_ID']); ?></p>
        <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['Contact_No']); ?></p>
        <p><strong>Rights:</strong> <?php echo htmlspecialchars($user['Rights']); ?></p>

        <a href="profile_edit.php" class="btn" style="margin-top: 1.5rem;">Edit Profile</a>
    </div>

</section>

<?php include '../includes/footer.php'; ?>