<?php
include '../includes/auth_check.php';

if ($_SESSION['Rights'] !== 'SENIOR') {
    header("Location: ../Login/dashboard/senior.php");
    exit();
}
?>
