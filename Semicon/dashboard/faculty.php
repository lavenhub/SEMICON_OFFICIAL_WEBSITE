<?php
include '../includes/auth_check.php';

if ($_SESSION['Rights'] !== 'FACULTY') {
    header("Location: ../Login/dashboard/faculty.php");
    exit();
}
?>
