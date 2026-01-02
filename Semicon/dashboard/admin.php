<?php
include '../includes/auth_check.php';

if ($_SESSION['Rights'] !== 'ADMIN') {
    header("Location: ../Login/dashboard/admin.php");
    exit();
}
?>
