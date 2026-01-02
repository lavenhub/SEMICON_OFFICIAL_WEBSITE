<?php include '../includes/head.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php
session_destroy();
header("Location: login.php");
?>

<?php include '../includes/footer.php'; ?>
