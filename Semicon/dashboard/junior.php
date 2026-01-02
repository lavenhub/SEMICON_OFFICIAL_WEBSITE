<?php
include '../includes/auth_check.php';

if ($_SESSION['Rights'] !== 'JUNIOR') {
    header("Location: ../Login/dashboard/junior.php");
    exit();
}
?>
