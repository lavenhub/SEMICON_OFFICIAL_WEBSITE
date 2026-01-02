<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php
include '../includes/db.php';

$uid = $_POST['User_ID'];
$pass = $_POST['Pass'];

$q = mysqli_query($conn,
    "SELECT * FROM users
    WHERE User_ID='$uid' AND Pass='$pass'"    
);

$user = mysqli_fetch_assoc($q);

if ($user) {
    /* approval check */
    if ($user['status'] !== 'APPROVED') {
        echo "Your account is pending approval";
        exit;
    } else {
        $_SESSION['User_ID'] = $user['User_ID'];
        $_SESSION['Username'] = $user['Username'];
        $_SESSION['Rights'] = $user['Rights'];

        switch ($user['Rights']) {
            case 'ADMIN':   header("Location: dashboard/admin.php"); break;
            case 'FACULTY': header("Location: dashboard/faculty.php"); break;
            case 'CORE':    header("Location: dashboard/core.php"); break;
            case 'SENIOR':  header("Location: dashboard/senior.php"); break;
            case 'JUNIOR':  header("Location: dashboard/junior.php"); break;
            default:        header("Location: dashboard/member.php");
        }
        exit;

    }
    
} else {
    echo "Invalid login";
}
?>

<?php include '../includes/footer.php'; ?>
