<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php
if (!isset($_SESSION['User_ID'])) {
    header("Location: login.php");
    exit();
}

switch ($_SESSION['Rights']) {
    case 'ADMIN':
        header("Location: ../dashboard/admin.php");
        break;
    
    case 'FACULTY':
        header("Location: ../dashboard/faculty.php");
        break;
    
    case 'CORE':
        header("Location: ../dashboard/core.php");
        break;

    case 'SENIOR':
        header("Location: ../dashboard/senior.php");
        break;
    
    case 'JUNIOR':
        header("Location: ../dashboard/junior.php");
        break;

    case 'MEMBER':
        header("Location: ../dashboard/member.php");
        break;
}
exit();
?>

<h2>Welcome <?php echo $_SESSION['Username']; ?></h2>



<a href="logout.php">Logout</a>

<?php include '../includes/footer.php'; ?>
