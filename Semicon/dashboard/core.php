<?php
include '../includes/auth_check.php';

if ($_SESSION['Rights'] !== 'CORE') {
    header("Location: ../Login/dashboard/core.php");
    exit();
}
?>
